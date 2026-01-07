<?php
namespace App\Core;

class Controller
{
    protected $db;
    protected $config;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->config = include('../config/config.php');

        // CSRF protection
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    protected function requireAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    protected function requireRole($role)
    {
        $this->requireAuth();

        if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== $role && $_SESSION['user']['role'] !== 'admin')) {
            View::addFlashMessage('danger', 'Nemáte dostatečná oprávnění.');
            header('Location: /dashboard');
            exit;
        }
    }

    protected function validateCsrfToken()
    {
        $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';

        if (!hash_equals($_SESSION['csrf_token'], $token)) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            return false;
        }

        return true;
    }

    protected function uploadFile($file, $allowedTypes = null, $maxSize = null)
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Chyba při nahrávání souboru.'];
        }

        $allowedTypes = $allowedTypes ?? $this->config['upload_allowed_types'];
        $maxSize = $maxSize ?? $this->config['upload_max_size'];

        if ($file['size'] > $maxSize) {
            return ['error' => 'Soubor je příliš velký.'];
        }

        $fileType = mime_content_type($file['tmp_name']);
        if (!in_array($fileType, $allowedTypes)) {
            return ['error' => 'Nepovolený typ souboru.'];
        }

        // Generování unikátního názvu
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $uploadPath = $this->config['upload_dir'] . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return [
                'success' => true,
                'filename' => $filename,
                'path' => $uploadPath
            ];
        }

        return ['error' => 'Nepodařilo se uložit soubor.'];
    }

    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }

    protected function sanitize($input)
    {
        if (is_array($input)) {
            return array_map([$this, 'sanitize'], $input);
        }

        return htmlspecialchars(strip_tags($input), ENT_QUOTES, 'UTF-8');
    }
}