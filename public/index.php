<?php
session_start();

// Inclure les contrôleurs (adapted to current folder layout)
// shared Model
require_once __DIR__ . '/../app/Models/Model.php';

require_once __DIR__ . '/../app/Controllers/front/HomeController.php';
require_once __DIR__ . '/../app/Controllers/front/AuthController.php';
require_once __DIR__ . '/../app/Controllers/front/ProblemController.php';
require_once __DIR__ . '/../app/Controllers/back/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/back/AdminController.php';
// interventions controller removed during cleanup

// Récupérer l'URL
$url = $_GET['url'] ?? 'home';

// Router
switch($url) {
    // --- PAGES PUBLIQUES ---
    case '':
    case 'home':
        // Use namespaced front HomeController if available
        $controller = new \App\Controllers\Front\HomeController();
        $controller->index();
        break;
        
    case 'login':
    case 'auth/authenticate':  // ← AJOUTÉ ICI
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            require_once __DIR__ . '/../app/views/front/auth/login.php';
        }
        break;
        
    case 'register':
    case 'auth/register':  // ← AJOUTÉ ICI
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->register();
        } else {
            require_once __DIR__ . '/../app/views/front/auth/register.php';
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
        
    case 'admin/problems/update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../app/controllers/admin/ProblemAdminController.php';
            $controller = new \App\Controllers\Admin\ProblemAdminController();
            $controller->update();
        }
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

    // --- EVENTS ---
    case 'events':
        require_once __DIR__ . '/../app/controllers/front/EventController.php';
        $controller = new \App\Controllers\Front\EventController();
        $controller->index();
        break;

    case 'events/form':
        require_once __DIR__ . '/../app/controllers/front/EventController.php';
        $controller = new \App\Controllers\Front\EventController();
        $controller->create();
        break;

    case 'events/create':
        require_once __DIR__ . '/../app/controllers/front/EventController.php';
        $controller = new \App\Controllers\Front\EventController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
        } else {
            // Show the event creation form
            require_once __DIR__ . '/../app/views/front/Events/form.php';
        }
        break;

    case 'events/edit':
        require_once __DIR__ . '/../app/controllers/front/EventController.php';
        $controller = new \App\Controllers\Front\EventController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->update();
        } else {
            $controller->edit();
        }
        break;

    case 'events/delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../app/controllers/front/EventController.php';
            $controller = new \App\Controllers\Front\EventController();
            $controller->destroy();
        }
        break;

    // --- PARTICIPANTS ---
    case 'participants':
        // show full participants list page (loads CSS/layout)
        require_once __DIR__ . '/../app/views/front/participants/list.php';
        break;

    case 'participants/create':
        // participant create form (full page with styles)
        require_once __DIR__ . '/../app/controllers/front/ParticipantController.php';
        $controller = new \App\Controllers\Front\ParticipantController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
        } else {
            require_once __DIR__ . '/../app/views/front/participants/form.php';
        }
        break;

    case 'participants/edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../app/controllers/front/ParticipantController.php';
            $controller = new \App\Controllers\Front\ParticipantController();
            $controller->update();
        }
        break;

    case 'participants/delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../app/controllers/front/ParticipantController.php';
            $controller = new \App\Controllers\Front\ParticipantController();
            $controller->destroy();
        }
        break;

    // interventions routes removed (module pruned)
        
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