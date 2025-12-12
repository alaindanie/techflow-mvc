<?php
class AdminController {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->checkAdminAccess();
    }

    private function checkAdminAccess() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            $_SESSION['error'] = "Accès réservé aux administrateurs";
            header('Location: /techflow-mvc/public/?url=dashboard');
            exit;
        }
    }

    public function dashboard() {
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    public function users() {
        require_once __DIR__ . '/../Models/Model.php';
        $model = new Model();
        $users = $model->getAllUsers();
        require_once __DIR__ . '/../views/admin/users.php';
    }

    public function events() {
        require_once __DIR__ . '/../views/admin/events.php';
    }

    public function problems() {
        require_once __DIR__ . '/../views/admin/problems.php';
    }

    public function statistics() {
        require_once __DIR__ . '/../views/admin/statistics.php';
    }
}