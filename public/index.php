<?php
session_start();

// Inclure les contrôleurs
require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/ProblemController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/AdminController.php';
require_once __DIR__ . '/../app/Controllers/InterventionController.php'; // ← AJOUTÉ ICI

// Récupérer l'URL
$url = $_GET['url'] ?? 'home';

// Router
switch($url) {
    // --- PAGES PUBLIQUES ---
    case '':
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;
        
    case 'login':
    case 'auth/authenticate':  // ← AJOUTÉ ICI
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            require_once '../app/views/auth/login.php';
        }
        break;
        
    case 'register':
    case 'auth/register':  // ← AJOUTÉ ICI
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->register();
        } else {
            require_once '../app/views/auth/register.php';
        }
        break;
        
    case 'logout':
    case 'auth/logout':  // ← AJOUTÉ ICI
        $controller = new AuthController();
        $controller->logout();
        break;
        
    // --- DASHBOARDS ---
    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;
        
    // --- BACKOFFICE ADMIN ---
    case 'admin':
        $controller = new AdminController();
        $controller->dashboard();
        break;
        
    case 'admin/users':
        $controller = new AdminController();
        $controller->users();
        break;
        
    case 'admin/events':
        $controller = new AdminController();
        $controller->events();
        break;
        
    case 'admin/problems':
        $controller = new AdminController();
        $controller->problems();
        break;
        
    case 'admin/statistics':
        $controller = new AdminController();
        $controller->statistics();
        break;
        
    // --- ESPACE CITOYEN ---
    case 'problems':
        $controller = new ProblemController();
        $controller->index();
        break;
        
    case 'problems/create':
        $controller = new ProblemController();
        // ProblemController::create() handles both GET (show form) and POST (submit)
        $controller->create();
        break;

    case 'problems/edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/edit_problem.php';
        }
        break;

    case 'problems/delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/delete_problem.php';
        }
        break;

    case 'interventions':
        $controller = new InterventionController();
        $controller->index();
        break;

    case 'interventions/create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../app/Controllers/InterventionController.php';
            $controller = new InterventionController();
            $controller->create();
        } else {
            require_once __DIR__ . '/../app/views/interventions_create.php';
        }
        break;
        
    // --- ERREURS ---
    case '403':
        http_response_code(403);
        echo "<h1>403 - Accès interdit</h1>";
        break;
        
    default:
        http_response_code(404);
        echo "<h1>404 - Page non trouvée</h1>";
        echo "<p>URL: " . htmlspecialchars($url) . "</p>";
        echo '<a href="/techflow-mvc/public/?url=home">Retour à l\'accueil</a>';
        break;
}