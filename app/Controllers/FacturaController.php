<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Factura;
use App\Models\Resolucion;
use App\Models\Pago;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dompdf\Dompdf;
use Dompdf\Options;

class FacturaController extends Controller
{
    public function index()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('facturas', 'ver')) {
            bloquear();
        }

        $model = new Factura();
        $facturas = $model->getAll();

        // Check permissions for actions
        $puede_crear = tiene_permiso('facturas', 'crear');
        $puede_editar = tiene_permiso('facturas', 'editar');
        $puede_eliminar = tiene_permiso('facturas', 'eliminar');

        $this->view('facturas/index', [
            'facturas' => $facturas,
            'puede_crear' => $puede_crear,
            'puede_editar' => $puede_editar,
            'puede_eliminar' => $puede_eliminar
        ]);
    }

    public function create()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('facturas', 'crear')) {
            bloquear();
        }

        $model = new Factura();
        $empresas = $model->getEmpresas();
        $clientes = $model->getClientes();
        $productos = $model->getProductos();
        $impuestos = $model->getImpuestos();

        // Fetch active resolution to show info if needed or validate
        $resolucion = (new Resolucion())->getActive();
        if (!$resolucion) {
            echo "<h2 style='color:red;'>No existe una resolución DIAN activa.</h2>";
            exit;
        }

        $this->view('facturas/create', [
            'empresas' => $empresas,
            'clientes' => $clientes,
            'productos' => $productos,
            'impuestos' => $impuestos,
            'resolucion' => $resolucion
        ]);
    }

    // New Public Method for Mobile View (QR Target)
    public function external()
    {
        // Public access, no auth check (safe for "vendible" requirement)
        $id = $_GET['id'] ?? null;
        if (!$id) {
            die("ID no especificado");
        }

        // --- PREVIEW MODE HANDLER ---
        if ($id === 'PREVIEW') {
            // Fake data for visual verification
            $factura = [
                'numero_factura' => 'PRE-001',
                'fecha_emision' => date('Y-m-d H:i:s'),
                'subtotal' => 100000,
                'impuestos' => 19000,
                'total' => 119000,
            ];
            $empresa = [
                'razon_social' => 'EMPRESA DEMO S.A.S',
                'nit' => '900.123.456-7',
                'direccion' => 'Calle Falsa 123',
                'telefono' => '3001234567'
            ];
            $cliente = [
                'nombre_cliente' => 'Cliente de Prueba',
                'numero_doc' => '123456789',
                'direccion' => 'Carrera 45 # 6-7',
                'email' => 'cliente@demo.com'
            ];
            $items = [
                ['nombre_producto' => 'Producto Demo 1', 'codigo_producto' => 'P001', 'cantidad' => 2, 'subtotal' => 50000],
                ['nombre_producto' => 'Producto Demo 2', 'codigo_producto' => 'P002', 'cantidad' => 1, 'subtotal' => 69000]
            ];
            $resolucion = [
                'numero_resolucion' => '18760000001',
                'fecha_resolucion' => '2024-01-01',
                'prefijo' => 'SETT',
                'consecutivo_inicial' => 1,
                'consecutivo_final' => 1000
            ];

            require __DIR__ . '/../Views/facturas/external.php';
            return;
        }
        // ----------------------------

        $model = new Factura();
        $factura = $model->find($id);

        if (!$factura) {
            die("Factura no encontrada");
        }

        $pdo = \App\Core\Database::getInstance()->getConnection();

        // Fetch related data
        $stmtEmp = $pdo->prepare("SELECT * FROM empresas WHERE id_empresa = ?");
        $stmtEmp->execute([$factura['id_empresa']]);
        $empresa = $stmtEmp->fetch(\PDO::FETCH_ASSOC);

        $stmtCli = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
        $stmtCli->execute([$factura['id_cliente']]);
        $cliente = $stmtCli->fetch(\PDO::FETCH_ASSOC);

        $stmtItems = $pdo->prepare("
             SELECT p.nombre_producto, p.codigo_producto, df.cantidad, df.precio_unitario, df.subtotal
             FROM detalle_factura df
             INNER JOIN productos p ON p.id_producto = df.id_producto
             WHERE df.id_factura = ?
        ");
        $stmtItems->execute([$id]);
        $items = $stmtItems->fetchAll(\PDO::FETCH_ASSOC);

        $resolucionModel = new Resolucion();
        $resolucion = $resolucionModel->getActive();

        // Directly require the view file since generic view() might include admin headers
        $viewPath = __DIR__ . '/../Views/facturas/external.php';
        if (file_exists($viewPath)) {
            extract([
                'factura' => $factura,
                'empresa' => $empresa,
                'cliente' => $cliente,
                'items' => $items,
                'resolucion' => $resolucion
            ]);
            require $viewPath;
        } else {
            die("View not found");
        }
    }

    public function preview()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('facturas', 'crear')) {
            bloquear();
        }

        if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
            require_once __DIR__ . '/../../vendor/autoload.php';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = \App\Core\Database::getInstance()->getConnection();

            // 1. Gather Data (Similar to store but without saving)
            $id_empresa = $_POST['id_empresa'];
            $id_cliente = $_POST['id_cliente'];
            $fecha_emision = date('Y-m-d H:i:s');

            // Fetch Entities
            $cliente_info = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
            $cliente_info->execute([$id_cliente]);
            $cliente = $cliente_info->fetch(\PDO::FETCH_ASSOC);

            $empresa_info = $pdo->prepare("SELECT * FROM empresas WHERE id_empresa = ?");
            $empresa_info->execute([$id_empresa]);
            $empresa = $empresa_info->fetch(\PDO::FETCH_ASSOC);

            $resolucionModel = new Resolucion();
            $resolucion = $resolucionModel->getActive();

            // Preview Number (Next available)
            $nuevo_numero = $resolucion['consecutivo_actual'] + 1;
            $numero_factura = ($resolucion['prefijo'] ? $resolucion['prefijo'] . '-' : '') . $nuevo_numero;

            // Items & Totals Logic
            $subtotal = 0;
            $items = [];

            if (isset($_POST['productos'])) {
                foreach ($_POST['productos'] as $prod) {
                    $qty = $prod['cantidad'];
                    $price = $prod['precio_unitario'];
                    $lineTotal = $qty * $price;
                    $subtotal += $lineTotal;

                    // Fetch product name/code for display
                    $stmtP = $pdo->prepare("SELECT nombre_producto, codigo_producto FROM productos WHERE id_producto = ?");
                    $stmtP->execute([$prod['id_producto']]);
                    $pData = $stmtP->fetch(\PDO::FETCH_ASSOC);

                    $items[] = [
                        'cantidad' => $qty,
                        'codigo_producto' => $pData['codigo_producto'] ?? 'N/A',
                        'nombre_producto' => $pData['nombre_producto'] ?? 'Producto desconocid',
                        'precio_unitario' => $price,
                        'subtotal' => $lineTotal
                    ];
                }
            }

            // Taxes
            $total_impuestos = 0;
            if (!empty($_POST['impuestos'])) {
                foreach ($_POST['impuestos'] as $imp) {
                    $val = $subtotal * ($imp['porcentaje'] / 100);
                    $total_impuestos += $val;
                }
            }
            $total = $subtotal + $total_impuestos;

            // Factura Data Wrapper
            $facturaData = [
                'numero_factura' => $numero_factura,
                'fecha_emision' => $fecha_emision,
                'subtotal' => $subtotal,
                'impuestos' => $total_impuestos,
                'total' => $total,
                'resolucion' => $resolucion,
                'referencia_pago' => 'PREV-' . strtoupper(uniqid())
            ];

            // Generate HTML
            $html = $this->generatePDFHtml($facturaData, $items, $empresa, $cliente, $resolucion, true);

            // Stream PDF
            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Previsualizacion_Factura.pdf", ["Attachment" => 0]);
            exit;
        }
    }

    public function store()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('facturas', 'crear')) {
            bloquear();
        }

        if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
            require_once __DIR__ . '/../../vendor/autoload.php';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $model = new Factura();
            $resolucionModel = new Resolucion();
            $resolucion = $resolucionModel->getActive();

            if (!$resolucion) {
                die("No active resolution.");
            }

            // Generate Number
            $nuevo_numero = $resolucion['consecutivo_actual'] + 1;
            if ($nuevo_numero > $resolucion['consecutivo_final']) {
                die("Resolution range exhausted.");
            }
            $numero_factura = ($resolucion['prefijo'] ? $resolucion['prefijo'] . '-' : '') . $nuevo_numero;

            // Process Data
            $id_empresa = $_POST['id_empresa'];
            $id_cliente = $_POST['id_cliente'];
            $fecha_emision = date('Y-m-d H:i:s');
            $estado = $_POST['estado'];

            // Calculate Totals & Items
            $subtotal = 0;
            $detalles = [];

            if (isset($_POST['productos'])) {
                foreach ($_POST['productos'] as $index => $prod) {
                    $qty = $prod['cantidad'];
                    $price = $prod['precio_unitario'];
                    $lineTotal = $qty * $price;
                    $subtotal += $lineTotal;

                    $detalles[] = [
                        'id_producto' => $prod['id_producto'],
                        'cantidad' => $qty,
                        'precio_unitario' => $price,
                        'subtotal' => $lineTotal
                    ];
                }
            }

            // Taxes
            $total_impuestos = 0;
            $impuestosInsert = [];
            if (!empty($_POST['impuestos'])) {
                foreach ($_POST['impuestos'] as $imp) {
                    $val = $subtotal * ($imp['porcentaje'] / 100);
                    $total_impuestos += $val;
                    $impuestosInsert[] = [
                        'id_impuesto' => $imp['id_impuesto'],
                        'valor' => $val
                    ];
                }
            }

            $total = $subtotal + $total_impuestos;

            $data = [
                'numero_factura' => $numero_factura,
                'id_empresa' => $id_empresa,
                'id_cliente' => $id_cliente,
                'id_usuario' => $_SESSION['id_usuario'],
                'fecha_emision' => $fecha_emision,
                'subtotal' => $subtotal,
                'impuestos' => $total_impuestos,
                'total' => $total,
                'estado' => $estado,
                'cufe' => null
            ];

            $id_factura = $model->create($data, $detalles, $impuestosInsert);

            if ($id_factura) {
                // Update Resolution
                $resolucionModel->incrementCurrent($resolucion['id_resolucion']);

                \log_activity('crear', "Creó la factura #$numero_factura (ID: $id_factura)", 'Facturas');

                // --- EMAIL & PDF LOGIC ---
                $pdo = \App\Core\Database::getInstance()->getConnection();

                $cliente_info = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
                $cliente_info->execute([$id_cliente]);
                $cliente = $cliente_info->fetch(\PDO::FETCH_ASSOC);

                $empresa_info = $pdo->prepare("SELECT * FROM empresas WHERE id_empresa = ?");
                $empresa_info->execute([$id_empresa]);
                $empresa = $empresa_info->fetch(\PDO::FETCH_ASSOC);

                if (!empty($cliente['email'])) {
                    // --- GENERATE PAYMENT REFERENCE AND CREATE PENDING PAYMENT ---
                    $pagoModel = new Pago();
                    // Just in case generateReference is not static or needs instance
                    $referencia_pago = $pagoModel->generateReference();

                    // Create pending payment record
                    $id_pago = $pagoModel->createPago([
                        'id_factura' => $id_factura,
                        'fecha_pago' => date('Y-m-d'),
                        'monto' => $total,
                        'id_metodo' => 1 // Default to efectivo, can be updated later
                    ]);

                    // Create payment details with reference
                    $pagoModel->createDetalle($id_pago, [
                        'referencia' => $referencia_pago,
                        'recibido_por' => 'Pendiente de pago'
                    ]);

                    $mail = new PHPMailer(true);
                    try {
                        // Prepare Data for PDF Generator
                        $stmtItems = $pdo->prepare("
                            SELECT p.nombre_producto, p.codigo_producto, df.cantidad, df.precio_unitario, df.subtotal
                            FROM detalle_factura df
                            INNER JOIN productos p ON p.id_producto = df.id_producto
                            WHERE df.id_factura = ?
                        ");
                        $stmtItems->execute([$id_factura]);
                        $items = $stmtItems->fetchAll(\PDO::FETCH_ASSOC);

                        $facturaData = $data;
                        $facturaData['id_factura'] = $id_factura; // Add ID for QR Link
                        $facturaData['referencia_pago'] = $referencia_pago;

                        $html = $this->generatePDFHtml($facturaData, $items, $empresa, $cliente, $resolucion);

                        // Create PDF
                        $options = new Options();
                        $options->set('isRemoteEnabled', true);
                        $dompdf = new Dompdf($options);
                        $dompdf->loadHtml($html);
                        $dompdf->setPaper('A4');
                        $dompdf->render();

                        $pdf_path = tempnam(sys_get_temp_dir(), 'factura_') . '.pdf';
                        file_put_contents($pdf_path, $dompdf->output());

                        // SMTP Settings
                        $mail->isSMTP();
                        $mail->Host = "smtp.gmail.com";
                        $mail->SMTPAuth = true;
                        $mail->Username = "gpfacturapro@gmail.com";
                        $mail->Password = "qldpshdyzgwoeeha";
                        $mail->SMTPSecure = 'tls';
                        $mail->Port = 587;
                        $mail->SMTPDebug = 0;

                        $mail->setFrom("gpfacturapro@gmail.com", "GP-Factura.Pro");
                        $mail->addAddress($cliente['email']);
                        $mail->isHTML(true);
                        $mail->Subject = "Factura Electrónica #$numero_factura";

                        $mail->Body = $this->generateEmailBody($facturaData, $items, $empresa, $cliente, $referencia_pago);

                        $mail->addAttachment($pdf_path, "Factura-$numero_factura.pdf");
                        $mail->send();

                        if (file_exists($pdf_path))
                            unlink($pdf_path); // Cleanup

                    } catch (Exception $e) {
                        die("<div style='background: #f8d7da; color: #721c24; padding: 20px;'>
                                <h3>Error al enviar el correo</h3>
                                <p>" . $mail->ErrorInfo . "</p>
                                <a href='/GP-Factura.Pro/facturas'>Volver a facturas</a>
                              </div>");
                    }
                }

                $this->redirect('/facturas');
            } else {
                echo "Error al guardar factura.";
            }
        }
    }

    private function generatePDFHtml($factura, $items, $empresa, $cliente, $resolucion, $isPreview = false)
    {
        // Colors
        $color_primary = '#2C3E50'; // Dark Blue
        $color_secondary = '#4CAF50'; // Green
        $color_accent = '#E8F5E9'; // Light Green

        $numero_factura = $factura['numero_factura'];
        $fecha_emision = $factura['fecha_emision'];
        $referencia_pago = $factura['referencia_pago'] ?? 'PREVIEW';
        $subtotal = $factura['subtotal'];
        $impuestos = $factura['impuestos'];
        $total = $factura['total'];

        $logo_path = __DIR__ . '/../../public/img/logo_factura.jpg';
        $logo_data = '';
        if (file_exists($logo_path)) {
            $type = pathinfo($logo_path, PATHINFO_EXTENSION);
            $data = file_get_contents($logo_path);
            $logo_data = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $total_letras = $this->numeroALetras($total);

        // QR Code Link to EXTERNAL MOBILE FRIENDLY VIEW
        // This links to the public view using the configured PUBLIC_URL
        $base_url = defined('PUBLIC_URL') ? PUBLIC_URL : 'http://localhost/GP-Factura.Pro';

        // Ensure no trailing slash
        $base_url = rtrim($base_url, '/');

        if ($isPreview) {
            $qr_link = "$base_url/facturas/external?id=PREVIEW";
        } elseif (isset($factura['id_factura'])) {
            $qr_link = "$base_url/facturas/external?id=" . $factura['id_factura'];
        } else {
            $qr_link = "$base_url/facturas";
        }

        $qr_data = urlencode($qr_link);
        $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=$qr_data&format=jpeg";

        $html = "
        <html>
        <head>
            <style>
                body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; margin: 0; padding: 0; font-size: 10px; }
                /* Increased bottom margin to prevent cut-off */
                @page { margin: 30px 40px 60px 40px; } 
                
                .header-container { width: 100%; margin-bottom: 20px; border-bottom: 4px solid $color_secondary; padding-bottom: 10px; }
                .logo-img { max-height: 80px; max-width: 200px; }
                .header-right { text-align: right; float: right; width: 40%; }
                .header-left { float: left; width: 55%; }
                
                .factura-title { font-size: 20px; font-weight: bold; color: $color_primary; text-transform: uppercase; margin: 0; }
                .factura-subtitle { font-size: 9px; color: #666; margin-bottom: 5px; text-transform: uppercase; }
                .factura-details { font-size: 11px; margin-top: 5px; }
                .factura-details strong { color: $color_primary; }
                
                .company-info { font-size: 10px; line-height: 1.4; color: #444; margin-top: 10px; }
                .company-name { font-size: 16px; font-weight: bold; color: $color_primary; margin-bottom: 4px; }
                
                .clear { clear: both; }
                
                .sections-container { width: 100%; margin: 20px 0; display: table; }
                .section-box { display: table-cell; width: 48%; vertical-align: top; padding: 10px; border: 1px solid #ddd; background: #fdfdfd; border-radius: 5px; }
                .spacer { display: table-cell; width: 4%; }
                
                .section-title { 
                    background: $color_secondary; 
                    color: white; 
                    padding: 4px 8px; 
                    font-weight: bold; 
                    text-transform: uppercase; 
                    font-size: 11px; 
                    border-radius: 3px;
                    display: inline-block;
                    margin-bottom: 8px;
                }
                
                .client-info p { margin: 2px 0; }
                .client-info strong { color: $color_primary; }
                
                table.items { width: 100%; border-collapse: collapse; margin-top: 15px; }
                table.items th { 
                    background: $color_secondary; 
                    color: white; 
                    padding: 8px 5px; 
                    font-size: 10px; 
                    text-transform: uppercase; 
                    text-align: center;
                    border: 1px solid #388E3C;
                }
                table.items td { border: 1px solid #ddd; padding: 6px; font-size: 10px; }
                table.items tr:nth-child(even) { background-color: $color_accent; }
                
                .text-right { text-align: right; }
                .text-center { text-align: center; }
                .text-bold { font-weight: bold; }
                
                /* Layout for Totals and Footer */
                .totals-container { width: 100%; margin-top: 20px; page-break-inside: avoid; }
                .totals-layout-table { width: 100%; border-collapse: collapse; }
                .totals-layout-left { width: 55%; vertical-align: top; padding-right: 20px; }
                .totals-layout-right { width: 45%; vertical-align: top; }
                
                .totals-table { width: 100%; border-collapse: collapse; }
                .totals-table td { padding: 5px; font-size: 11px; }
                .totals-table .label { text-align: right; color: #555; font-weight: bold; padding-right: 10px; }
                .totals-table .value { text-align: right; color: #333; width: 100px; }
                .total-final { background: $color_primary; color: white; font-size: 14px; padding: 8px; font-weight: bold; border-radius: 4px; }
                
                .amount-words { 
                    background: #f0f0f0; 
                    padding: 10px; 
                    border-left: 4px solid $color_primary;
                    font-size: 10px; 
                    color: #555;
                    border-radius: 3px;
                }
                
                .footer-fiscal { 
                    margin-top: 30px; 
                    padding-top: 15px; 
                    border-top: 2px dashed #ccc; 
                    font-size: 9px; 
                    color: #777; 
                    page-break-inside: avoid; 
                }
                .text-mini { font-size: 8px; color: #999; }
                
                .qr-layout-table { width: 100%; border-collapse: collapse; }
                .qr-cell { width: 110px; vertical-align: top; }
                .info-cell { vertical-align: top; padding-left: 10px; }

            </style>
        </head>
        <body>
            
            <div class='header-container'>
                <div class='header-left'>
                    " . ($logo_data ? "<img src='$logo_data' class='logo-img'>" : "") . "
                    <div class='company-info'>
                        <div class='company-name'>{$empresa['razon_social']}</div>
                        <strong>NIT:</strong> {$empresa['nit']}<br>
                        <strong>Dirección:</strong> {$empresa['direccion']}<br>
                        <strong>Teléfono:</strong> {$empresa['telefono']}<br>
                        <strong>Régimen:</strong> Responsable de IVA
                    </div>
                </div>
                <div class='header-right'>
                    <h2 class='factura-title'>FACTURA DE VENTA</h2>
                    <div class='factura-subtitle'>No. {$resolucion['prefijo']}-{$numero_factura}</div>
                    
                    <div class='factura-details'>
                        <strong>FACTURA No:</strong> $numero_factura<br>
                        <strong>FECHA EMISIÓN:</strong> $fecha_emision<br>
                        <strong>CIUDAD:</strong> Bogotá D.C.<br>
                        <strong>FORMA DE PAGO:</strong> Contado
                    </div>
                </div>
                <div class='clear'></div>
            </div>

            <div class='sections-container'>
                <div class='section-box'>
                    <div class='section-title'>VENDEDOR</div>
                    <div class='client-info'>
                        <strong>{$empresa['razon_social']}</strong><br>
                        NIT: {$empresa['nit']}<br>
                        {$empresa['direccion']}
                    </div>
                </div>
                <div class='spacer'></div>
                <div class='section-box'>
                    <div class='section-title'>CLIENTE</div>
                    <div class='client-info'>
                        <strong>{$cliente['nombre_cliente']}</strong><br>
                        ID: {$cliente['numero_doc']}<br>
                        Dir: {$cliente['direccion']}<br>
                        Email: {$cliente['email']}
                    </div>
                </div>
            </div>

            <table class='items'>
                <thead>
                    <tr>
                        <th width='10%'>CANT</th>
                        <th width='15%'>UNIDAD</th>
                        <th width='15%'>CÓDIGO</th>
                        <th width='30%'>DESCRIPCIÓN</th>
                        <th width='15%'>P. UNITARIO</th>
                        <th width='15%'>IMPORTE</th>
                    </tr>
                </thead>
                <tbody>";

        foreach ($items as $item) {
            $html .= "<tr>
                <td class='text-center'>{$item['cantidad']}</td>
                <td class='text-center'>Unidad</td>
                <td class='text-center'>{$item['codigo_producto']}</td>
                <td>{$item['nombre_producto']}</td>
                <td class='text-right'>$" . number_format($item['precio_unitario'], 2) . "</td>
                <td class='text-right'>$" . number_format($item['subtotal'], 2) . "</td>
            </tr>";
        }

        $html .= "
                </tbody>
            </table>
            
            <br>

            <!-- Totals Section using Table Layout for stability -->
            <div class='totals-container'>
                <table class='totals-layout-table'>
                    <tr>
                        <td class='totals-layout-left'>
                            <div class='amount-words'>
                                <strong>SON:</strong><br>
                                $total_letras
                                <br><br>
                                <small>Referencia interna: <strong>$referencia_pago</strong></small>
                            </div>
                        </td>
                        <td class='totals-layout-right'>
                            <table class='totals-table'>
                                <tr>
                                    <td class='label'>SUBTOTAL:</td>
                                    <td class='value'>$" . number_format($subtotal, 2) . "</td>
                                </tr>
                                <tr>
                                    <td class='label'>DESCUENTO:</td>
                                    <td class='value'>$0.00</td>
                                </tr>
                                <tr>
                                    <td class='label'>IMPUESTOS (19%):</td>
                                    <td class='value'>$" . number_format($impuestos, 2) . "</td>
                                </tr>
                                <tr>
                                    <td colspan='2' style='padding-top: 5px;'>
                                        <div class='total-final'>
                                            <span style='float:left'>TOTAL:</span>
                                            <span style='float:right'>$" . number_format($total, 2) . "</span>
                                            <div style='clear:both'></div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>

            <div class='footer-fiscal'>
                <table class='qr-layout-table'>
                    <tr>
                        <td class='qr-cell'>
                             <img src='$qr_url' width='100' height='100' alt='QR Code'>
                        </td>
                        <td class='info-cell'>
                            <strong>Consulta tu Factura en Línea</strong><br>
                            Este documento es una factura de venta válida.<br>
                            Escanea el código QR para ver el documento original en nuestro sistema.<br>
                            Generado automáticamente por <strong>GP-Factura.Pro</strong><br>
                            Resolución DIAN No. {$resolucion['numero_resolucion']} del {$resolucion['fecha_resolucion']} - Rango: {$resolucion['prefijo']}{$resolucion['consecutivo_inicial']} a {$resolucion['prefijo']}{$resolucion['consecutivo_final']}
                        </td>
                    </tr>
                </table>
            </div>
            
            <div style='text-align:center; margin-top:20px;' class='text-mini'>
                 Gracias por su confianza.
            </div>

        </body>
        </html>
        ";

        return $html;
    }

    private function generateEmailBody($factura, $items, $empresa, $cliente, $ref)
    {
        $numero = $factura['numero_factura'];
        $total = number_format($factura['total'], 2);
        $subtotal = number_format($factura['subtotal'], 2);
        $impuestos = number_format($factura['impuestos'], 2);
        $fecha = date('d/m/Y', strtotime($factura['fecha_emision']));

        // Build items table rows
        $itemsHtml = '';
        foreach ($items as $item) {
            $itemNombre = htmlspecialchars($item['nombre_producto']);
            $itemCodigo = htmlspecialchars($item['codigo_producto'] ?? 'N/A');
            $itemCantidad = $item['cantidad'];
            $itemPrecio = number_format($item['precio_unitario'], 2);
            $itemSubtotal = number_format($item['subtotal'], 2);

            $itemsHtml .= "
                                <tr>
                                    <td style=\"padding: 12px 8px; border-bottom: 1px solid #21262d; color: #c9d1d9; font-size: 14px;\">$itemCodigo</td>
                                    <td style=\"padding: 12px 8px; border-bottom: 1px solid #21262d; color: #c9d1d9; font-size: 14px;\">$itemNombre</td>
                                    <td style=\"padding: 12px 8px; border-bottom: 1px solid #21262d; color: #8b949e; text-align: center; font-size: 14px;\">$itemCantidad</td>
                                    <td style=\"padding: 12px 8px; border-bottom: 1px solid #21262d; color: #8b949e; text-align: right; font-size: 14px;\">\$$itemPrecio</td>
                                    <td style=\"padding: 12px 8px; border-bottom: 1px solid #21262d; color: #ffffff; text-align: right; font-weight: bold; font-size: 14px;\">\$$itemSubtotal</td>
                                </tr>";
        }

        // Get protocol and host for links
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $baseUrl = $protocol . '://' . $host . (defined('BASE_URL') ? BASE_URL : '');

        return '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; background-color: #0d1117; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\'; color: #ffffff;">
<center>
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 650px; background-color: #0d1117; margin: 0 auto; border-collapse: collapse;">
        <!-- Header -->
        <tr>
            <td style="padding: 30px 20px; border-bottom: 1px solid #21262d;">
                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td align="left" style="font-size: 20px; font-weight: bold; color: #ffffff;">
                            <span style="color: #ff3333; font-size: 24px;">&#9830;</span> GP-Factura.Pro
                        </td>
                        <td align="right">
                            <a href="' . $baseUrl . '/facturas" style="background-color: #1f6feb; color: #ffffff; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: bold; display: inline-block; font-family: sans-serif;">Ver Facturas</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Main Content -->
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <!-- Invoice Icon -->
                <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                    <tr>
                        <td style="width: 80px; height: 80px; background-color: #238636; border-radius: 20px; text-align: center; vertical-align: middle;">
                            <span style="font-size: 40px; color: #ffffff;">&#128196;</span>
                        </td>
                    </tr>
                </table>
                
                <h1 style="font-size: 26px; font-weight: bold; margin-top: 30px; margin-bottom: 10px; color: #ffffff;">Nueva Factura Electrónica</h1>
                
                <p style="font-size: 18px; color: #7d8590; margin-top: 0; margin-bottom: 30px;">
                    Hola, <strong style="color: #ffffff;">' . htmlspecialchars($cliente['nombre_cliente']) . '</strong>
                </p>
                
                <p style="font-size: 16px; color: #8b949e; line-height: 1.6; margin-bottom: 30px; max-width: 480px; margin-left: auto; margin-right: auto;">
                    Adjunto encontrarás tu factura electrónica <strong style="color: #58a6ff;">#' . $numero . '</strong> correspondiente a tu compra del ' . $fecha . '.
                </p>

                <!-- Invoice Summary Box -->
                <table border="0" cellpadding="0" cellspacing="0" style="margin: 30px auto; background-color: #161b22; border: 1px solid #30363d; border-radius: 8px; max-width: 500px; width: 100%;">
                    <tr>
                        <td style="padding: 25px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="padding: 8px 0; color: #8b949e; font-size: 14px;">Factura:</td>
                                    <td align="right" style="padding: 8px 0; color: #ffffff; font-size: 14px; font-weight: bold;">#' . $numero . '</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #8b949e; font-size: 14px;">Fecha:</td>
                                    <td align="right" style="padding: 8px 0; color: #ffffff; font-size: 14px;">' . $fecha . '</td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="padding: 15px 0 10px 0; border-top: 1px solid #21262d;">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td style="padding: 4px 0; color: #8b949e; font-size: 14px;">Subtotal:</td>
                                                <td align="right" style="padding: 4px 0; color: #c9d1d9; font-size: 14px;">$' . $subtotal . '</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 4px 0; color: #8b949e; font-size: 14px;">Impuestos:</td>
                                                <td align="right" style="padding: 4px 0; color: #c9d1d9; font-size: 14px;">$' . $impuestos . '</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0 0 0; color: #ffffff; font-size: 18px; font-weight: bold; border-top: 2px solid #238636;">Total:</td>
                                    <td align="right" style="padding: 15px 0 0 0; color: #3fb950; font-size: 22px; font-weight: bold; border-top: 2px solid #238636;">$' . $total . '</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- Payment Reference -->
                <div style="margin: 30px auto; padding: 20px; background-color: #1f6feb; border-radius: 8px; max-width: 500px;">
                    <p style="margin: 0 0 8px 0; color: #ffffff; font-size: 14px; font-weight: bold;">Referencia de Pago:</p>
                    <p style="margin: 0; color: #ffffff; font-family: monospace; font-size: 20px; letter-spacing: 2px; font-weight: bold;">' . $ref . '</p>
                </div>

                <!-- Items Table (Optional - can be collapsed) -->
                <details style="margin: 30px auto; max-width: 580px; width: 100%;">
                    <summary style="cursor: pointer; padding: 15px; background-color: #161b22; border: 1px solid #30363d; border-radius: 8px; color: #58a6ff; font-size: 14px; font-weight: bold; list-style: none;">
                        &#9660; Ver detalles de productos
                    </summary>
                    <div style="margin-top: 10px; background-color: #0d1117; border: 1px solid #30363d; border-radius: 8px; overflow: hidden;">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: #161b22;">
                                    <th style="padding: 12px 8px; text-align: left; color: #8b949e; font-size: 12px; text-transform: uppercase; font-weight: 600; border-bottom: 2px solid #21262d;">Código</th>
                                    <th style="padding: 12px 8px; text-align: left; color: #8b949e; font-size: 12px; text-transform: uppercase; font-weight: 600; border-bottom: 2px solid #21262d;">Producto</th>
                                    <th style="padding: 12px 8px; text-align: center; color: #8b949e; font-size: 12px; text-transform: uppercase; font-weight: 600; border-bottom: 2px solid #21262d;">Cant.</th>
                                    <th style="padding: 12px 8px; text-align: right; color: #8b949e; font-size: 12px; text-transform: uppercase; font-weight: 600; border-bottom: 2px solid #21262d;">Precio</th>
                                    <th style="padding: 12px 8px; text-align: right; color: #8b949e; font-size: 12px; text-transform: uppercase; font-weight: 600; border-bottom: 2px solid #21262d;">Total</th>
                                </tr>
                            </thead>
                            <tbody>' . $itemsHtml . '
                            </tbody>
                        </table>
                    </div>
                </details>

                <div style="margin-top: 40px; font-size: 14px; color: #484f58;">
                    <p style="margin: 5px 0;">Gracias por tu compra.</p>
                    <p style="margin: 5px 0;">Si tienes alguna pregunta, no dudes en contactarnos.</p>
                </div>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding: 30px 20px; text-align: center; border-top: 1px solid #21262d; background-color: #0d1117;">
                <div style="font-size: 16px; font-weight: bold; color: #ffffff; margin-bottom: 15px;">
                    <span style="color: #ff3333; font-size: 20px;">&#9830;</span> GP-Factura.Pro
                </div>
                
                <p style="font-size: 13px; color: #484f58; margin: 10px 0;">
                    Sistema de Facturación Electrónica
                </p>
                
                <p style="font-size: 12px; color: #484f58; margin: 20px 0 10px 0;">
                    &copy; ' . date('Y') . ' GP-Factura.Pro. Todos los derechos reservados.
                </p>
                
                <div style="margin-top: 20px;">
                    <a href="mailto:gpfacturapro@gmail.com" style="color: #58a6ff; text-decoration: none; font-size: 13px; margin: 0 10px;">Soporte</a>
                    <span style="color: #21262d;">|</span>
                    <a href="' . $baseUrl . '" style="color: #58a6ff; text-decoration: none; font-size: 13px; margin: 0 10px;">Sitio Web</a>
                </div>
            </td>
        </tr>
    </table>
</center>
</body>
</html>
    ';
    }

    private function numeroALetras($amount)
    {
        $valor = intval($amount);
        return "SON: " . number_format($valor, 0, '', '.') . " PESOS M/CTE";
    }

    public function show()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/facturas');
        }

        $model = new Factura();
        $factura = $model->find($id);

        if (!$factura) {
            $this->redirect('/facturas');
        }

        $this->view('facturas/show', ['factura' => $factura]);
    }

    public function delete()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('facturas', 'eliminar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            $model = new Factura();
            try {
                $factura = $model->find($id);
                $numero = $factura['numero_factura'] ?? $id;

                $model->delete($id);
                \log_activity('Eliminar Factura', "Factura #$numero eliminada", 'Facturas');

                $this->redirect('/facturas');
            } catch (\PDOException $e) {
                if ($e->getCode() == '23000') {
                    $this->redirect('/facturas?error=constraint_violation');
                } else {
                    $this->redirect('/facturas?error=unknown');
                }
            } catch (\Exception $e) {
                $this->redirect('/facturas?error=unknown');
            }
        } else {
            $this->redirect('/facturas');
        }
    }

    public function edit()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('facturas', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/facturas');
        }

        $model = new Factura();
        $factura = $model->find($id);

        if (!$factura) {
            $this->redirect('/facturas');
        }

        $empresas = $model->getEmpresas();
        $clientes = $model->getClientes();
        $productos = $model->getProductos();

        $this->view('facturas/edit', [
            'factura' => $factura,
            'empresas' => $empresas,
            'clientes' => $clientes,
            'productos' => $productos
        ]);
    }

    public function update()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('facturas', 'editar')) {
            bloquear();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/facturas');
        }

        $id = $_POST['id_factura'] ?? null;
        if (!$id) {
            $this->redirect('/facturas');
        }

        $pdo = \App\Core\Database::getInstance()->getConnection();

        try {
            $pdo->beginTransaction();

            $subtotal_calculado = 0;

            if (isset($_POST['cantidad']) && is_array($_POST['cantidad'])) {
                $stmtDetail = $pdo->prepare("
                    UPDATE detalle_factura
                    SET id_producto = ?, cantidad = ?, precio_unitario = ?, subtotal = ?
                    WHERE id_detalle = ?
                ");

                foreach ($_POST['cantidad'] as $id_detalle => $cantidad) {
                    $id_producto = $_POST['producto'][$id_detalle];
                    $precio = $_POST['precio'][$id_detalle];
                    $subtotal_linea = $cantidad * $precio;

                    $subtotal_calculado += $subtotal_linea;

                    $stmtDetail->execute([
                        $id_producto,
                        $cantidad,
                        $precio,
                        $subtotal_linea,
                        $id_detalle
                    ]);
                }
            }

            $impuestos_calculados = $subtotal_calculado * 0.19;
            $total_calculado = $subtotal_calculado + $impuestos_calculados;

            $stmt = $pdo->prepare("
                UPDATE facturas 
                SET id_empresa = ?, id_cliente = ?, numero_factura = ?, 
                    fecha_emision = ?, subtotal = ?, impuestos = ?, total = ?, estado = ?
                WHERE id_factura = ?
            ");

            $stmt->execute([
                $_POST['id_empresa'] ?: null,
                $_POST['id_cliente'] ?: null,
                $_POST['numero_factura'],
                $_POST['fecha_emision'],
                $subtotal_calculado,
                $impuestos_calculados,
                $total_calculado,
                $_POST['estado'],
                $id
            ]);

            $pdo->commit();
            \log_activity('Actualizar Factura', "Factura #{$_POST['numero_factura']} actualizada (ID: $id)", 'Facturas');
            $this->redirect('/facturas');

        } catch (\Exception $e) {
            $pdo->rollBack();
            die("Error al actualizar factura: " . $e->getMessage());
        }
    }
}
