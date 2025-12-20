<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Usuario;

class PerfilController extends Controller
{
    private $userModel;

    public function __construct()
    {
        require_once __DIR__ . '/../Core/auth.php';
        require_login();
        $this->userModel = new Usuario();
    }

    public function updateAvatar()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
            $id = $_SESSION['id_usuario'] ?? $_SESSION['user_id'];

            if ($_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $_FILES['avatar']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                if (in_array($ext, $allowed)) {
                    $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $newFilename = 'avatar_' . $id . '_' . time() . '.' . $ext;
                    $destPath = $uploadDir . $newFilename;

                    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $destPath)) {

                        // Delete old avatar
                        $oldUser = $this->userModel->find($id);
                        if (!empty($oldUser['avatar']) && file_exists($uploadDir . $oldUser['avatar'])) {
                            @unlink($uploadDir . $oldUser['avatar']);
                        }

                        // Update DB
                        $this->userModel->updateProfile($id, ['avatar' => $newFilename]);

                        // Update Session
                        $_SESSION['avatar'] = $newFilename;

                        \log_activity('editar', "Actualizó su foto de perfil", 'Perfil');

                        echo json_encode(['success' => true, 'avatar_url' => BASE_URL . '/public/uploads/avatars/' . $newFilename]);
                        exit;
                    }
                }
            }
        }

        echo json_encode(['success' => false, 'message' => 'Error al subir imagen']);
        exit;
    }
}
