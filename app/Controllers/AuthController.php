<?php
class AuthController {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once '../utils/validation.php';

            // Récupération et nettoyage des données
            $email = sanitizeString($_POST['email'] ?? '');
            $password = sanitizeString($_POST['password'] ?? '');

            // Validation des champs
            $errors = [];

            if ($error = validateRequired($email, 'email')) $errors[] = $error;
            if ($error = validateEmail($email)) $errors[] = $error;
            if ($error = validateRequired($password, 'mot de passe')) $errors[] = $error;
            if ($error = validateLength($password, 6, 255, 'mot de passe')) $errors[] = $error;

            if (!empty($errors)) {
                $_SESSION['error'] = implode(' ', $errors);
                header('Location: /techflow-mvc/public/?url=login');
                exit;
            }
            
            // Connexion à la base de données
            require_once '../app/models/Model.php';
            $model = new Model();
            
            // Vérifier l'utilisateur
            // Model exposes findUserByEmail
            $user = method_exists($model, 'getUserByEmail') ? $model->getUserByEmail($email) : $model->findUserByEmail($email);
            
            if ($user && password_verify($password, $user['password'])) {
                // Connexion réussie
                // Ensure session contains both `name` and `first_name` for compatibility
                $displayName = $user['name'] ?? ($user['first_name'] ?? '');
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'email' => $user['email'],
                    'name' => $displayName,
                    'first_name' => $displayName,
                    'role' => $user['role']
                ];
                
                $_SESSION['success'] = "Connexion réussie !";
                
                // Rediriger selon le rôle
                if ($user['role'] === 'admin') {
                    header('Location: /techflow-mvc/public/?url=admin');
                } else {
                    header('Location: /techflow-mvc/public/?url=dashboard');
                }
                exit;
            } else {
                // Échec de connexion
                $_SESSION['error'] = "Email ou mot de passe incorrect";
                header('Location: /techflow-mvc/public/?url=login');
                exit;
            }
        }
    }

    public function showLogin() {
        require_once '../app/views/auth/login.php';
    }

    public function register() {
        // Logique d'inscription
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Traiter l'inscription
            $_SESSION['success'] = "Inscription réussie !";
            header('Location: /techflow-mvc/public/?url=login');
            exit;
        }
    }

    public function showRegister() {
        require_once '../app/views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        header('Location: /techflow-mvc/public/?url=home');
        exit;
    }
}