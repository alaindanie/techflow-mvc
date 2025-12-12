<?php
class ProblemController {
    private $problemModel;
    private $categoryModel;
    private $commentModel;

    public function __construct() {
        $this->problemModel = new Model('problems');
        $this->categoryModel = new Model('categories');
        $this->commentModel = new Model('comments');
    }

    public function index() {
        $problems = $this->problemModel->getProblemsWithDetails();
        $categories = $this->categoryModel->getAll();
        require_once '../app/views/problems/index.php';
    }

    public function create() {
        if ($_POST && isset($_SESSION['user'])) {
            $data = [
                'user_id' => $_SESSION['user']['id'],
                'category_id' => $_POST['category_id'],
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'location' => $_POST['location'],
                'urgency' => $_POST['urgency'],
                'status' => 'signalé',
                'image_url' => $_POST['image_url'] ?? null
            ];
            
            $problemId = $this->problemModel->create($data);
            
            if ($problemId) {
                header('Location: index.php?action=problems&created=1');
                exit;
            }
        } else {
            $categories = $this->categoryModel->getAll();
            require_once '../app/views/problems/create.php';
        }
    }

    public function detail() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?action=problems');
            exit;
        }

        $problem = $this->problemModel->find($id);
        $comments = $this->commentModel->getAll("problem_id = $id", "created_at ASC");
        
        if ($_POST && isset($_SESSION['user'])) {
            $commentData = [
                'problem_id' => $id,
                'user_id' => $_SESSION['user']['id'],
                'content' => $_POST['content']
            ];
            $this->commentModel->create($commentData);
            header('Location: index.php?action=problem-detail&id=' . $id);
            exit;
        }

        require_once '../app/views/problems/detail.php';
    }
}
?>