<?php
require_once __DIR__ . '/../Models/Model.php';

class InterventionController {
    private $model;
    public function __construct() {
        $this->model = new Model('interventions');
    }
    public function index() {
        $interventions = $this->model->getAll();
        require __DIR__ . '/../views/interventions.php';
    }
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check if user is logged in
            if (!isset($_SESSION['user'])) {
                header('Location: index.php?url=login');
                exit;
            }

            // Check if user is agent or admin
            if ($_SESSION['user']['role'] !== 'agent' && $_SESSION['user']['role'] !== 'admin') {
                header('Location: index.php?url=interventions/create&error=not_agent');
                exit;
            }

            // Validate that the problem_id exists
            $problemModel = new Model('problems');
            $problem = $problemModel->find($_POST['problem_id']);
            if (!$problem) {
                header('Location: index.php?url=interventions/create&error=invalid_problem');
                exit;
            }

            // Map form data to database columns
            $statusMap = [
                'En cours' => 'en cours',
                'Terminée' => 'terminée',
                'Annulée' => 'annulée'
            ];

            $data = [
                'problem_id' => $_POST['problem_id'],
                'agent_id' => $_SESSION['user']['id'],
                'title' => 'Intervention pour problème #' . $_POST['problem_id'],
                'description' => $_POST['description'],
                'status' => $statusMap[$_POST['status']] ?? 'planifiée',
                'scheduled_date' => $_POST['date'] . ' 00:00:00',
                'notes' => 'Durée estimée: ' . $_POST['duree']
            ];

            $interventionId = $this->model->create($data);

            if ($interventionId) {
                header('Location: index.php?url=interventions&created=1');
                exit;
            } else {
                header('Location: index.php?url=interventions/create&error=creation_failed');
                exit;
            }
        }
    }
}
