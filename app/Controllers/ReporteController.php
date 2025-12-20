<?php

namespace App\Controllers;

use App\Models\Pago;
use App\Models\EstadisticaMensual;

require_once __DIR__ . '/../Core/auth.php';

class ReporteController
{
    protected $pagoModel;
    protected $estadisticaModel;

    public function __construct()
    {
        require_login();
        $this->pagoModel = new Pago();
        $this->estadisticaModel = new EstadisticaMensual();
    }

    public function metodos()
    {
        $user = current_user();

        // Check for date filters
        $startDate = $_GET['start_date'] ?? null;
        $endDate = $_GET['end_date'] ?? null;

        $stats = $this->pagoModel->getStatsByMethodFiltered($startDate, $endDate);

        // Get monthly historical statistics
        $monthly_stats = $this->estadisticaModel->getLast12Months();

        // If no stats found, try to sync from facturas (first run or missing data)
        if (empty($monthly_stats)) {
            $this->estadisticaModel->syncFromFacturas();
            $monthly_stats = $this->estadisticaModel->getLast12Months();
        }

        // Prepare data for view
        $data = [
            'stats' => $stats,
            'total_general' => array_sum(array_column($stats, 'total_monto')),
            'count_general' => array_sum(array_column($stats, 'total_pagos')),
            'monthly_stats' => $monthly_stats,
            'user' => $user
        ];

        include __DIR__ . '/../views/reportes/metodos.php';
    }

    public function detalle_metodo($request)
    {
        header('Content-Type: application/json');

        try {
            $id_metodo = $request['id'] ?? $_GET['id'] ?? null;
            $startDate = $request['start_date'] ?? $_GET['start_date'] ?? null;
            $endDate = $request['end_date'] ?? $_GET['end_date'] ?? null;

            // Validate inputs if necessary
            if (empty($id_metodo)) {
                throw new \Exception('ID de método requerido');
            }

            $detalles = $this->pagoModel->getPagosByMethod($id_metodo, $startDate, $endDate);

            echo json_encode(['success' => true, 'data' => $detalles]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }


    public function get_users()
    {
        header('Content-Type: application/json');
        try {
            $usuarioModel = new \App\Models\Usuario();
            $users = $usuarioModel->getAll();

            // Filter only necessary fields for security
            $safeUsers = array_map(function ($u) {
                return [
                    'id_usuario' => $u['id_usuario'],
                    'nombre_usuario' => $u['nombre_usuario'],
                    'email' => $u['email']
                ];
            }, $users);

            echo json_encode(['success' => true, 'data' => $safeUsers]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function reporte_pdf($request)
    {
        // 1. Get Data (Same logic as metodos)
        $startDate = $request['start_date'] ?? $_GET['start_date'] ?? null;
        $endDate = $request['end_date'] ?? $_GET['end_date'] ?? null;
        $mode = $request['mode'] ?? $_GET['mode'] ?? 'download'; // download or email
        $userId = $request['user_id'] ?? $_GET['user_id'] ?? null;

        $stats = $this->pagoModel->getStatsByMethodFiltered($startDate, $endDate);
        $monthly_stats = $this->estadisticaModel->getLast12Months();

        $total_general = array_sum(array_column($stats, 'total_monto'));
        $count_general = array_sum(array_column($stats, 'total_pagos'));

        // 2. Render View to HTML
        ob_start();
        include __DIR__ . '/../views/reportes/pdf_template.php';
        $html = ob_get_clean();

        // 3. Setup Dompdf
        require_once __DIR__ . '/../../vendor/autoload.php';
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        if ($mode === 'email') {
            header('Content-Type: application/json');
            try {
                if (!$userId)
                    throw new \Exception("Usuario no seleccionado");

                $usuarioModel = new \App\Models\Usuario();
                $targetUser = $usuarioModel->find($userId);
                if (!$targetUser || empty($targetUser['email']))
                    throw new \Exception("Usuario no válido o sin email");

                $pdfOutput = $dompdf->output();

                // 4. Send Email via PHPMailer
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

                // Server settings (Assuming standard config or pulling from config.php if available)
                // For this example, I'll use standard local mail() or SMTP if configured in env. 
                // IF YOU HAVE A HELPER FUNCTION FOR MAIL, USE IT. 
                // Checking previous context, user had PHPMailer issues before. I will assume basic setup.

                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; // Adjust if needed
                $mail->SMTPAuth = true;
                $mail->Username = 'gpfacturapro@gmail.com'; // Replace with env var if possible
                $mail->Password = 'qldpshdyzgwoeeha'; // Replace with env var if possible
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('gpfacturapro@gmail.com', 'GP-Factura.Pro');
                $mail->addAddress($targetUser['email'], $targetUser['nombre_usuario']);

                $mail->isHTML(true);
                $mail->Subject = 'Reporte de Estadisticas - GP-Factura.Pro';
                $mail->Body = 'Adjunto encontrarás el reporte de estadísticas generado recientemente.';

                $mail->addStringAttachment($pdfOutput, 'Reporte_Estadisticas.pdf');

                $mail->send();
                echo json_encode(['success' => true, 'message' => 'Correo enviado exitosamente a ' . $targetUser['email']]);

            } catch (\Exception $e) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Error al enviar: ' . $e->getMessage()]); // $mail->ErrorInfo
            }
            exit;
        } else {
            // Download Mode
            $dompdf->stream("Reporte_Estadisticas.pdf", ["Attachment" => true]);
            exit;
        }
    }
}
