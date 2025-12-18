<?php
// Lightweight controller adapter to handle routes under `?url=events/...`
require_once __DIR__ . '/../Models/EventModel.php';

class EventsController {
    public function index()
    {
        $model = new EventModel();
        try { $events = $model->getAll(); } catch (Exception $e) { $events = []; $events_error = $e->getMessage(); }
        require_once (defined('APP_ROOT') ? APP_ROOT . '/app/views/front/event list.php' : __DIR__ . '/../../views/front/event list.php');
    }

    public function form()
    {
        $model = new EventModel();
        $event = null;
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $event = $model->find($id);
        }
        // also provide list for select boxes if needed
        try { $events = $model->getAll(); } catch (Exception $e) { $events = []; }
        require_once (defined('APP_ROOT') ? APP_ROOT . '/app/views/front/event form.php' : __DIR__ . '/../../views/front/event form.php');
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ?url=events'); exit; }
        $model = new EventModel();

        // detect AJAX/JSON
        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (isset($_SERVER['HTTP_ACCEPT']) && stripos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

        $input = file_get_contents('php://input');
        $payload = json_decode($input, true);
        $post = is_array($payload) ? $payload : $_POST;

        $data = [
            'title' => trim($post['title'] ?? ''),
            'description' => trim($post['description'] ?? ''),
            'location' => trim($post['location'] ?? ''),
            'event_date' => trim($post['event_date'] ?? null),
            'capacity' => isset($post['capacity']) && $post['capacity'] !== '' ? (int)$post['capacity'] : null
        ];

        // server-side validation
        $errors = [];
        if ($data['title'] === '') $errors['title'] = 'Titre requis';
        if ($data['location'] === '') $errors['location'] = 'Lieu requis';

        if (!empty($errors)){
            if ($isAjax){ header('Content-Type: application/json; charset=utf-8'); http_response_code(400); echo json_encode(['success'=>false,'errors'=>$errors]); return; }
            if (session_status() !== PHP_SESSION_ACTIVE) session_start(); $_SESSION['form_errors'] = $errors; $_SESSION['form_old'] = $data; header('Location: ?url=events/form'); exit;
        }

        // prevent duplicate: look for existing event with same title+date+location
        try{
            $existing = $model->findByUnique($data['title'], $data['event_date'], $data['location']);
            if ($existing){
                if ($isAjax){ header('Content-Type: application/json; charset=utf-8'); http_response_code(409); echo json_encode(['success'=>false,'error'=>'Événement similaire déjà présent']); return; }
                if (session_status() !== PHP_SESSION_ACTIVE) session_start(); $_SESSION['form_errors'] = ['general' => 'Événement similaire déjà présent']; $_SESSION['form_old'] = $data; header('Location: ?url=events/form'); exit;
            }
            $id = $model->create($data);
            if ($isAjax){ header('Content-Type: application/json; charset=utf-8'); echo json_encode(['success'=>true,'id'=>$id,'created'=>($id?true:false)]); return; }
            header('Location: ?url=events'); exit;
        } catch (Exception $e) {
            if ($isAjax){ header('Content-Type: application/json; charset=utf-8'); http_response_code(500); echo json_encode(['success'=>false,'error'=>$e->getMessage()]); return; }
            if (session_status() !== PHP_SESSION_ACTIVE) session_start(); $_SESSION['form_errors'] = ['general' => $e->getMessage()]; $_SESSION['form_old'] = $data; header('Location: ?url=events/form'); exit;
        }
    }

    public function edit()
    {
        $model = new EventModel();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Detect AJAX/JSON requests
            $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
                || (isset($_SERVER['HTTP_ACCEPT']) && stripos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

            // Accept both regular form POST and JSON body
            $input = file_get_contents('php://input');
            $payload = json_decode($input, true);
            $post = is_array($payload) ? $payload : $_POST;

            $id = isset($post['id']) ? (int)$post['id'] : 0;
            if ($id <= 0) {
                if ($isAjax) {
                    header('Content-Type: application/json; charset=utf-8'); http_response_code(400);
                    echo json_encode(['success' => false, 'error' => 'ID invalide']); return;
                }
                header('Location: ?url=events'); exit;
            }

            $data = [
                'title' => trim($post['title'] ?? ''),
                'description' => trim($post['description'] ?? null),
                'location' => trim($post['location'] ?? ''),
                'event_date' => trim($post['event_date'] ?? null),
                'capacity' => isset($post['capacity']) && $post['capacity'] !== '' ? (int)$post['capacity'] : null
            ];

            // Server-side validation
            $errors = [];
            if ($data['title'] === '') $errors['title'] = 'Titre requis';
            if ($data['location'] === '') $errors['location'] = 'Lieu requis';

            if (!empty($errors)) {
                if ($isAjax) {
                    header('Content-Type: application/json; charset=utf-8'); http_response_code(400);
                    echo json_encode(['success' => false, 'errors' => $errors]); return;
                }
                if (session_status() !== PHP_SESSION_ACTIVE) session_start();
                $_SESSION['form_errors'] = $errors; $_SESSION['form_old'] = $data;
                header('Location: ?url=events/form&id=' . $id); exit;
            }

            try {
                $model->update($id, $data);
                if ($isAjax) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['success' => true, 'id' => $id, 'updated' => $data]); return;
                }
                header('Location: ?url=events'); exit;
            } catch (Exception $e) {
                if ($isAjax) {
                    header('Content-Type: application/json; charset=utf-8'); http_response_code(500);
                    echo json_encode(['success' => false, 'error' => $e->getMessage()]); return;
                }
                if (session_status() !== PHP_SESSION_ACTIVE) session_start();
                $_SESSION['form_errors'] = ['general' => $e->getMessage()];
                $_SESSION['form_old'] = $data;
                header('Location: ?url=events/form&id=' . $id); exit;
            }
        }
        // GET -> show form
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $event = $id > 0 ? $model->find($id) : null;
        try { $events = $model->getAll(); } catch (Exception $e) { $events = []; }
        require_once (defined('APP_ROOT') ? APP_ROOT . '/app/views/front/event form.php' : __DIR__ . '/../../views/front/event form.php');
    }

    public function confirm_delete()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) { echo 'ID invalide'; return; }
        $model = new EventModel();
        $event = $model->find($id);
        require_once (defined('APP_ROOT') ? APP_ROOT . '/app/views/front/confirm_delete.php' : __DIR__ . '/../../views/front/confirm_delete.php');
    }

    public function delete()
    {
        // Accept POST or JSON body
        $id = 0;
        if (isset($_POST['id'])) $id = (int)$_POST['id'];
        else {
            $input = file_get_contents('php://input');
            $json = json_decode($input, true);
            if (!empty($json['id'])) $id = (int)$json['id'];
        }
        if ($id <= 0) { header('Location: ?url=events'); exit; }
        $model = new EventModel();
        try { $model->delete($id); } catch (Exception $e) {}
        // If AJAX call expects JSON
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => true, 'id' => $id]);
            return;
        }
        header('Location: ?url=events'); exit;
    }
}
