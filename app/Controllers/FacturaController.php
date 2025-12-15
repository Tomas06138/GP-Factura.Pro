<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Factura;
use App\Models\Resolucion;
use App\Models\Pago;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dompdf\Dompdf;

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

    public function store()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('facturas', 'crear')) {
            bloquear();
        }

        // Ensure vendor is loaded if not already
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
            // Automatic Date: Ignore POST, use server time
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

                // --- EMAIL & PDF LOGIC ---
                // Obtener cliente y empresa directamente con PDO (igual que en referencia)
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
                        // Create PDF
                        $dompdf = new Dompdf();

                        // Fetch items from DB for consistency
                        $pdo = \App\Core\Database::getInstance()->getConnection();
                        $stmtItems = $pdo->prepare("
                            SELECT p.nombre_producto, df.cantidad, df.precio_unitario, df.subtotal
                            FROM detalle_factura df
                            INNER JOIN productos p ON p.id_producto = df.id_producto
                            WHERE df.id_factura = ?
                        ");
                        $stmtItems->execute([$id_factura]);
                        $items = $stmtItems->fetchAll(\PDO::FETCH_ASSOC);

                        // PDF HTML Structure - Traditional Business Format
                        $html = "
                        <style>
                            body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; margin: 0; padding: 25px; font-size: 11px; }
                            .invoice-header { border-bottom: 3px solid #1e3c72; padding-bottom: 15px; margin-bottom: 20px; }
                            .header-grid { display: table; width: 100%; }
                            .header-left { display: table-cell; width: 60%; vertical-align: top; }
                            .header-right { display: table-cell; width: 40%; vertical-align: top; text-align: right; }
                            .company-name { font-size: 20px; font-weight: bold; color: #1e3c72; margin: 0 0 8px 0; }
                            .company-info { font-size: 10px; line-height: 1.6; color: #555; }
                            .invoice-title { font-size: 24px; font-weight: bold; color: #1e3c72; margin: 0 0 5px 0; }
                            .invoice-number { font-size: 14px; font-weight: bold; color: #333; margin: 3px 0; }
                            .invoice-date { font-size: 10px; color: #666; }
                            
                            .info-section { margin: 20px 0; }
                            .section-grid { display: table; width: 100%; margin-bottom: 15px; }
                            .section-left { display: table-cell; width: 50%; vertical-align: top; padding-right: 10px; }
                            .section-right { display: table-cell; width: 50%; vertical-align: top; padding-left: 10px; }
                            
                            .info-box { border: 1px solid #ddd; padding: 12px; background: #f9f9f9; border-radius: 4px; }
                            .info-box-title { font-size: 11px; font-weight: bold; color: #1e3c72; text-transform: uppercase; margin: 0 0 8px 0; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
                            .info-box p { margin: 4px 0; font-size: 10px; line-height: 1.5; }
                            .info-box p strong { color: #333; }
                            
                            .payment-box { border: 2px solid #667eea; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; border-radius: 6px; margin: 15px 0; }
                            .payment-box-title { font-size: 12px; font-weight: bold; text-align: center; margin: 0 0 10px 0; text-transform: uppercase; }
                            .payment-ref-box { background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.4); padding: 12px; border-radius: 4px; text-align: center; }
                            .payment-ref-label { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; margin: 0 0 6px 0; opacity: 0.9; }
                            .payment-ref-number { font-size: 18px; font-weight: bold; letter-spacing: 2px; font-family: 'Courier New', monospace; margin: 0; }
                            .payment-instructions { font-size: 9px; margin: 10px 0 0 0; line-height: 1.6; opacity: 0.95; }
                            
                            table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                            thead { background: #1e3c72; color: white; }
                            thead th { padding: 10px 8px; text-align: left; font-size: 10px; font-weight: 600; text-transform: uppercase; border: 1px solid #1e3c72; }
                            tbody tr { border-bottom: 1px solid #ddd; }
                            tbody tr:nth-child(even) { background: #f9f9f9; }
                            tbody td { padding: 8px; font-size: 10px; border: 1px solid #ddd; }
                            tbody td.center { text-align: center; }
                            tbody td.right { text-align: right; }
                            tbody td.desc { font-weight: 500; }
                            
                            .totals-container { margin-top: 20px; }
                            .totals-grid { display: table; width: 100%; }
                            .totals-left { display: table-cell; width: 60%; vertical-align: top; }
                            .totals-right { display: table-cell; width: 40%; vertical-align: top; }
                            .totals-box { border: 1px solid #ddd; background: #f5f5f5; padding: 12px; }
                            .totals-row { display: table; width: 100%; margin-bottom: 6px; }
                            .totals-label { display: table-cell; text-align: right; padding-right: 15px; font-size: 11px; color: #555; }
                            .totals-value { display: table-cell; text-align: right; font-size: 11px; font-weight: 600; color: #333; width: 120px; }
                            .totals-final { border-top: 2px solid #1e3c72; padding-top: 8px; margin-top: 8px; }
                            .totals-final .totals-label { font-size: 13px; font-weight: bold; color: #1e3c72; text-transform: uppercase; }
                            .totals-final .totals-value { font-size: 16px; font-weight: bold; color: #1e3c72; }
                            
                            .footer-notes { margin-top: 25px; padding-top: 15px; border-top: 1px solid #ddd; font-size: 9px; color: #666; text-align: center; line-height: 1.6; }
                        </style>
                        
                        <!-- Header -->
                        <div class='invoice-header'>
                            <div class='header-grid'>
                                <div class='header-left'>
                                    <h1 class='company-name'>{$empresa['razon_social']}</h1>
                                    <div class='company-info'>
                                        <strong>NIT:</strong> {$empresa['nit']}<br>
                                        <strong>Dirección:</strong> {$empresa['direccion']}<br>
                                        <strong>Teléfono:</strong> {$empresa['telefono']}<br>
                                        <strong>Email:</strong> {$empresa['email']}
                                    </div>
                                </div>
                                <div class='header-right'>
                                    <h2 class='invoice-title'>FACTURA</h2>
                                    <p class='invoice-number'>N° $numero_factura</p>
                                    <p class='invoice-date'>Fecha: $fecha_emision</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Client and Payment Info -->
                        <div class='info-section'>
                            <div class='section-grid'>
                                <div class='section-left'>
                                    <div class='info-box'>
                                        <h3 class='info-box-title'>Facturar a:</h3>
                                        <p><strong>{$cliente['nombre_cliente']}</strong></p>
                                        <p><strong>{$cliente['tipo_doc']}:</strong> {$cliente['numero_doc']}</p>
                                        <p><strong>Dirección:</strong> {$cliente['direccion']}</p>
                                        <p><strong>Email:</strong> {$cliente['email']}</p>
                                    </div>
                                </div>
                                <div class='section-right'>
                                    <div class='payment-box'>
                                        <h3 class='payment-box-title'>💳 Información de Pago</h3>
                                        <div class='payment-ref-box'>
                                            <p class='payment-ref-label'>Referencia de Pago</p>
                                            <p class='payment-ref-number'>$referencia_pago</p>
                                        </div>
                                        <p class='payment-instructions'>
                                            ✓ Use esta referencia al realizar su pago<br>
                                            ✓ Conserve este número para consultas<br>
                                            ✓ Válida para todos los métodos de pago
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Items Table -->
                        <table>
                            <thead>
                                <tr>
                                    <th style='width: 8%; text-align: center;'>CANT.</th>
                                    <th style='width: 52%;'>DESCRIPCIÓN</th>
                                    <th style='width: 20%; text-align: right;'>PRECIO UNIT.</th>
                                    <th style='width: 20%; text-align: right;'>TOTAL</th>
                                </tr>
                            </thead>
                            <tbody>";

                        foreach ($items as $index => $item) {
                            $html .= "
                                <tr>
                                    <td class='center'>{$item['cantidad']}</td>
                                    <td class='desc'>{$item['nombre_producto']}</td>
                                    <td class='right'>$" . number_format($item['precio_unitario'], 2) . "</td>
                                    <td class='right'>$" . number_format($item['subtotal'], 2) . "</td>
                                </tr>";
                        }

                        $html .= "
                            </tbody>
                        </table>
                        
                        <!-- Totals -->
                        <div class='totals-container'>
                            <div class='totals-grid'>
                                <div class='totals-left'></div>
                                <div class='totals-right'>
                                    <div class='totals-box'>
                                        <div class='totals-row'>
                                            <div class='totals-label'>Subtotal:</div>
                                            <div class='totals-value'>$" . number_format($subtotal, 2) . "</div>
                                        </div>
                                        <div class='totals-row'>
                                            <div class='totals-label'>Impuestos:</div>
                                            <div class='totals-value'>$" . number_format($total_impuestos, 2) . "</div>
                                        </div>
                                        <div class='totals-row totals-final'>
                                            <div class='totals-label'>Total a Pagar:</div>
                                            <div class='totals-value'>$" . number_format($total, 2) . "</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Footer -->
                        <div class='footer-notes'>
                            <p><strong>Gracias por su preferencia</strong></p>
                            <p>Este documento es una factura electrónica generada por GP-Factura.Pro y tiene validez legal.</p>
                            <p>Para consultas o aclaraciones, por favor contacte a gpfacturapro@gmail.com</p>
                        </div>
                        ";

                        $dompdf->loadHtml($html);
                        $dompdf->setPaper('A4');
                        $dompdf->render();

                        $pdf_path = tempnam(sys_get_temp_dir(), 'factura_') . '.pdf';
                        file_put_contents($pdf_path, $dompdf->output());

                        // SMTP Settings (exactamente como en factura_create.php)
                        $mail->isSMTP();
                        $mail->Host = "smtp.gmail.com";
                        $mail->SMTPAuth = true;
                        $mail->Username = "gpfacturapro@gmail.com";
                        $mail->Password = "qldpshdyzgwoeeha";
                        $mail->SMTPSecure = 'tls';
                        $mail->Port = 587;
                        $mail->SMTPDebug = 0; // 0 = off, 2 = debug output

                        $mail->setFrom("gpfacturapro@gmail.com", "GP-Factura.Pro");
                        $mail->addAddress($cliente['email']);
                        $mail->isHTML(true);
                        $mail->Subject = "Factura Electrónica #$numero_factura";

                        // Email Body - Traditional Business Format (matching PDF)
                        $mail->Body = "
                        <div style='max-width: 750px; margin: 0 auto; font-family: Arial, Helvetica, sans-serif; background-color: #ffffff; border: 1px solid #ddd;'>
                            
                            <!-- Header Section -->
                            <div style='border-bottom: 3px solid #1e3c72; padding: 25px 30px; background: #f8f9fa;'>
                                <table width='100%' cellpadding='0' cellspacing='0'>
                                    <tr>
                                        <td style='width: 60%; vertical-align: top;'>
                                            <h1 style='margin: 0 0 10px 0; font-size: 22px; font-weight: bold; color: #1e3c72;'>{$empresa['razon_social']}</h1>
                                            <p style='margin: 3px 0; font-size: 12px; color: #555; line-height: 1.6;'>
                                                <strong>NIT:</strong> {$empresa['nit']}<br>
                                                <strong>Dirección:</strong> {$empresa['direccion']}<br>
                                                <strong>Teléfono:</strong> {$empresa['telefono']}<br>
                                                <strong>Email:</strong> {$empresa['email']}
                                            </p>
                                        </td>
                                        <td style='width: 40%; vertical-align: top; text-align: right;'>
                                            <h2 style='margin: 0 0 8px 0; font-size: 26px; font-weight: bold; color: #1e3c72;'>FACTURA</h2>
                                            <p style='margin: 3px 0; font-size: 15px; font-weight: bold; color: #333;'>N° $numero_factura</p>
                                            <p style='margin: 3px 0; font-size: 12px; color: #666;'>Fecha: $fecha_emision</p>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            
                            <!-- Main Content -->
                            <div style='padding: 30px;'>
                                
                                <!-- Client and Payment Info -->
                                <table width='100%' cellpadding='0' cellspacing='0' style='margin-bottom: 25px;'>
                                    <tr>
                                        <td style='width: 50%; vertical-align: top; padding-right: 10px;'>
                                            <div style='border: 1px solid #ddd; padding: 15px; background: #f9f9f9; border-radius: 6px;'>
                                                <h3 style='margin: 0 0 10px 0; font-size: 13px; font-weight: bold; color: #1e3c72; text-transform: uppercase; border-bottom: 1px solid #ddd; padding-bottom: 6px;'>Facturar a:</h3>
                                                <p style='margin: 5px 0; font-size: 12px; line-height: 1.6;'>
                                                    <strong style='color: #333;'>{$cliente['nombre_cliente']}</strong><br>
                                                    <strong>{$cliente['tipo_doc']}:</strong> {$cliente['numero_doc']}<br>
                                                    <strong>Dirección:</strong> {$cliente['direccion']}<br>
                                                    <strong>Email:</strong> {$cliente['email']}
                                                </p>
                                            </div>
                                        </td>
                                        <td style='width: 50%; vertical-align: top; padding-left: 10px;'>
                                            <div style='border: 2px solid #667eea; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 18px; border-radius: 8px;'>
                                                <h3 style='margin: 0 0 12px 0; font-size: 14px; font-weight: bold; text-align: center; text-transform: uppercase;'>💳 Información de Pago</h3>
                                                <div style='background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.4); padding: 14px; border-radius: 6px; text-align: center;'>
                                                    <p style='margin: 0 0 8px 0; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.9;'>Referencia de Pago</p>
                                                    <p style='margin: 0; font-size: 20px; font-weight: bold; letter-spacing: 2px; font-family: Courier, monospace;'>$referencia_pago</p>
                                                </div>
                                                <p style='margin: 12px 0 0 0; font-size: 11px; line-height: 1.6; opacity: 0.95;'>
                                                    ✓ Use esta referencia al realizar su pago<br>
                                                    ✓ Conserve este número para consultas<br>
                                                    ✓ Válida para todos los métodos de pago
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                                
                                <!-- Items Table -->
                                <table cellpadding='0' cellspacing='0' width='100%' style='border-collapse: collapse; margin: 20px 0;'>
                                    <thead>
                                        <tr style='background: #1e3c72; color: white;'>
                                            <th style='padding: 12px 10px; text-align: center; font-size: 11px; font-weight: 600; text-transform: uppercase; border: 1px solid #1e3c72; width: 10%;'>CANT.</th>
                                            <th style='padding: 12px 10px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; border: 1px solid #1e3c72; width: 50%;'>DESCRIPCIÓN</th>
                                            <th style='padding: 12px 10px; text-align: right; font-size: 11px; font-weight: 600; text-transform: uppercase; border: 1px solid #1e3c72; width: 20%;'>PRECIO UNIT.</th>
                                            <th style='padding: 12px 10px; text-align: right; font-size: 11px; font-weight: 600; text-transform: uppercase; border: 1px solid #1e3c72; width: 20%;'>TOTAL</th>
                                        </tr>
                                    </thead>
                                    <tbody>";

                        foreach ($items as $index => $item) {
                            $rowBg = ($index % 2 == 0) ? '#ffffff' : '#f9f9f9';
                            $mail->Body .= "
                                        <tr style='background: $rowBg;'>
                                            <td style='padding: 10px; text-align: center; border: 1px solid #ddd; font-size: 12px;'>{$item['cantidad']}</td>
                                            <td style='padding: 10px; border: 1px solid #ddd; font-size: 12px; font-weight: 500;'>{$item['nombre_producto']}</td>
                                            <td style='padding: 10px; text-align: right; border: 1px solid #ddd; font-size: 12px;'>$" . number_format($item['precio_unitario'], 2) . "</td>
                                            <td style='padding: 10px; text-align: right; border: 1px solid #ddd; font-size: 12px; font-weight: 600;'>$" . number_format($item['subtotal'], 2) . "</td>
                                        </tr>";
                        }

                        $mail->Body .= "
                                    </tbody>
                                </table>
                                
                                <!-- Totals Section -->
                                <table width='100%' cellpadding='0' cellspacing='0' style='margin-top: 25px;'>
                                    <tr>
                                        <td style='width: 60%;'></td>
                                        <td style='width: 40%;'>
                                            <div style='border: 1px solid #ddd; background: #f5f5f5; padding: 15px;'>
                                                <table width='100%' cellpadding='0' cellspacing='0'>
                                                    <tr>
                                                        <td style='text-align: right; padding: 5px 10px 5px 0; font-size: 13px; color: #555;'>Subtotal:</td>
                                                        <td style='text-align: right; padding: 5px 0; font-size: 13px; font-weight: 600; color: #333; width: 120px;'>$" . number_format($subtotal, 2) . "</td>
                                                    </tr>
                                                    <tr>
                                                        <td style='text-align: right; padding: 5px 10px 5px 0; font-size: 13px; color: #555;'>Impuestos:</td>
                                                        <td style='text-align: right; padding: 5px 0; font-size: 13px; font-weight: 600; color: #333;'>$" . number_format($total_impuestos, 2) . "</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan='2' style='border-top: 2px solid #1e3c72; padding-top: 10px; margin-top: 8px;'></td>
                                                    </tr>
                                                    <tr>
                                                        <td style='text-align: right; padding: 8px 10px 0 0; font-size: 15px; font-weight: bold; color: #1e3c72; text-transform: uppercase;'>Total a Pagar:</td>
                                                        <td style='text-align: right; padding: 8px 0 0 0; font-size: 18px; font-weight: bold; color: #1e3c72;'>$" . number_format($total, 2) . "</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                                
                            </div>
                            
                            <!-- Footer -->
                            <div style='border-top: 1px solid #ddd; padding: 20px 30px; background: #f8f9fa; text-align: center;'>
                                <p style='margin: 5px 0; font-size: 13px; font-weight: 600; color: #333;'>Gracias por su preferencia</p>
                                <p style='margin: 5px 0; font-size: 11px; color: #666; line-height: 1.6;'>
                                    Este documento es una factura electrónica generada por GP-Factura.Pro y tiene validez legal.<br>
                                    Para consultas o aclaraciones, contacte a gpfacturapro@gmail.com
                                </p>
                            </div>
                            
                        </div>";

                        $mail->addAttachment($pdf_path, "Factura-$numero_factura.pdf");
                        $mail->send();

                        if (file_exists($pdf_path))
                            unlink($pdf_path); // Cleanup

                    } catch (Exception $e) {
                        // Critical: Show error to user
                        die("<div style='background: #f8d7da; color: #721c24; padding: 20px; font-family: sans-serif; border: 1px solid #f5c6cb; border-radius: 5px; max-width: 600px; margin: 20px auto;'>
                                <h3>Error al enviar el correo</h3>
                                <p>La factura se guardó, pero no se pudo enviar el email.</p>
                                <p><strong>Detalle del error:</strong> " . $mail->ErrorInfo . "</p>
                                <a href='/GP-Factura.Pro/facturas' style='display: inline-block; margin-top: 10px; color: #721c24; font-weight: bold;'>Volver a facturas</a>
                              </div>");
                    }
                }

                $this->redirect('/facturas');
            } else {
                echo "Error al guardar factura.";
            }
        }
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
                $model->delete($id);
                $this->redirect('/facturas');
            } catch (\PDOException $e) {
                // Check for foreign key constraint violation (SQLSTATE 23000)
                if ($e->getCode() == '23000') {
                    $this->redirect('/facturas?error=constraint_violation');
                } else {
                    // Re-throw or generic error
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

        // Load related data for dropdowns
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

            // Recalculate totals based on product details
            $subtotal_calculado = 0;

            // Update invoice details (products) and calculate new subtotal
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

                    // Accumulate subtotal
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

            // Calculate taxes (assuming 19% IVA)
            $impuestos_calculados = $subtotal_calculado * 0.19;
            $total_calculado = $subtotal_calculado + $impuestos_calculados;

            // Update main invoice data with recalculated values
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
            $this->redirect('/facturas');

        } catch (\Exception $e) {
            $pdo->rollBack();
            die("Error al actualizar factura: " . $e->getMessage());
        }
    }
}
