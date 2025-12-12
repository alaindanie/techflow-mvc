<?php
require_once '../app/Models/Model.php';

class HomeController {
    public function index() {
        // Utiliser le layout commun pour afficher la home
        ob_start();
        require '../app/views/home.php';
        $content = ob_get_clean();
        $title = 'Accueil';
        require '../app/views/layout.php';
    }

    public function reportProblem() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $category_id = (int)($_POST['category_id'] ?? 0);
            $location = trim($_POST['location'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $urgency = trim($_POST['urgency'] ?? '');

            if (empty($title) || empty($category_id) || empty($location) || empty($description) || empty($urgency)) {
                echo "Tous les champs sont requis.";
                return;
            }

            $model = new Model();
            $data = [
                'user_id' => null, // Anonymous
                'category_id' => $category_id,
                'title' => $title,
                'description' => $description,
                'location' => $location,
                'urgency' => $urgency,
                'status' => 'signalé',
                'is_public' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $result = $model->insert('problems', $data);
            if ($result) {
                echo "Merci pour votre signalement ! Il a été enregistré et sera traité dans les plus brefs délais.";
            } else {
                echo "Erreur lors de l'enregistrement du signalement.";
            }
        } else {
            header('Location: ?url=home');
        }
    }
}
