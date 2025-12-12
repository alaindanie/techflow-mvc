<?php
class Model {
    protected $db;
    protected $table;

    public function __construct($table = null) {
        $this->table = $table;
        $this->connect();
    }
    
    private function connect() {
        try {
            // Use centralized database configuration
            require_once __DIR__ . '/../config/database.php';

            $host = DatabaseConfig::$host;
            $dbname = DatabaseConfig::$dbname;
            $username = DatabaseConfig::$username;
            $password = DatabaseConfig::$password;

            $this->db = new PDO(
                "mysql:host={$host};dbname={$dbname}",
                $username,
                $password
            );
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->exec("SET NAMES utf8");
        } catch(PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }
    
    // Méthode pour exécuter des requêtes
    protected function executeQuery($sql, $params = []) {
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch(PDOException $e) {
            die("Erreur SQL : " . $e->getMessage());
        }
    }
    
    // =========================================================================
    // MÉTHODES USER (Authentification + Gestion utilisateurs)
    // =========================================================================
    
    // Récupérer tous les utilisateurs
    public function getAllUsers() {
        $sql = "SELECT id, email, name AS first_name, '' AS last_name, role, created_at FROM users ORDER BY created_at DESC";
        $stmt = $this->executeQuery($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Compter le nombre total d'utilisateurs
    public function getTotalUsers() {
        $sql = "SELECT COUNT(*) as total FROM users";
        $stmt = $this->executeQuery($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    // Trouver un utilisateur par ID
    public function findUserById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->executeQuery($sql, ['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Trouver un utilisateur par email
    public function findUserByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->executeQuery($sql, ['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Créer un nouvel utilisateur
    public function createUser($userData) {
        // The DB stores a single `name` column. Accept first_name/last_name and concatenate.
        $fullName = trim(($userData['first_name'] ?? '') . ' ' . ($userData['last_name'] ?? ''));
        if ($fullName === '') $fullName = ($userData['name'] ?? '');

        $sql = "INSERT INTO users (name, email, password, role) 
                VALUES (:name, :email, :password, :role)";

        return $this->executeQuery($sql, [
            'name' => $fullName,
            'email' => $userData['email'],
            'password' => password_hash($userData['password'], PASSWORD_DEFAULT),
            'role' => $userData['role'] ?? 'citizen'
        ]);
    }
    
    // Mettre à jour un utilisateur
    public function updateUser($id, $userData) {
        // Update name (single column) from provided first_name/last_name or name
        $fullName = trim(($userData['first_name'] ?? '') . ' ' . ($userData['last_name'] ?? ''));
        if ($fullName === '') $fullName = ($userData['name'] ?? '');

        $sql = "UPDATE users SET name = :name, role = :role WHERE id = :id";
        return $this->executeQuery($sql, [
            'name' => $fullName,
            'role' => $userData['role'],
            'id' => $id
        ]);
    }
    
    // Supprimer un utilisateur
    public function deleteUser($id) {
        $sql = "DELETE FROM users WHERE id = :id";
        return $this->executeQuery($sql, ['id' => $id]);
    }
    
    // Récupérer les utilisateurs par rôle
    public function getUsersByRole($role) {
        $sql = "SELECT * FROM users WHERE role = :role ORDER BY created_at DESC";
        $stmt = $this->executeQuery($sql, ['role' => $role]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Vérifier les identifiants de connexion
    public function verifyCredentials($email, $password) {
        $user = $this->findUserByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    // Vérifier si un email existe déjà
    public function emailExists($email) {
        $user = $this->findUserByEmail($email);
        return $user !== false;
    }

    // Mettre à jour le rôle d'un utilisateur
    public function updateUserRole($userId, $newRole) {
        $sql = "UPDATE users SET role = :role WHERE id = :id";
        return $this->executeQuery($sql, [
            'role' => $newRole,
            'id' => $userId
        ]);
    }
    
    // =========================================================================
    // MÉTHODES PROBLEM (Gestion des problèmes signalés)
    // =========================================================================
    
    // Récupérer tous les problèmes
    public function getAllProblems() {
        $sql = "SELECT * FROM problems ORDER BY created_at DESC";
        $stmt = $this->executeQuery($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Compter le nombre total de problèmes
    public function getTotalProblems() {
        $sql = "SELECT COUNT(*) as total FROM problems";
        $stmt = $this->executeQuery($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    // Compter les problèmes résolus
    public function getSolvedProblems() {
        $sql = "SELECT COUNT(*) as total FROM problems WHERE status = 'resolved'";
        $stmt = $this->executeQuery($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    // Compter les interventions en cours
    public function getActiveInterventions() {
        $sql = "SELECT COUNT(*) as total FROM problems WHERE status = 'in_progress'";
        $stmt = $this->executeQuery($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    // Récupérer les problèmes par statut
    public function getProblemsByStatus($status) {
        $sql = "SELECT p.*, u.name AS first_name, '' AS last_name 
            FROM problems p 
            LEFT JOIN users u ON p.user_id = u.id 
            WHERE p.status = :status 
            ORDER BY p.created_at DESC";
        $stmt = $this->executeQuery($sql, ['status' => $status]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Récupérer un problème par ID
    public function findProblemById($id) {
        $sql = "SELECT p.*, u.name AS first_name, '' AS last_name 
            FROM problems p 
            LEFT JOIN users u ON p.user_id = u.id 
            WHERE p.id = :id";
        $stmt = $this->executeQuery($sql, ['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Créer un nouveau problème
    public function createProblem($problemData) {
        $sql = "INSERT INTO problems (user_id, title, description, location, category, urgency, status) 
                VALUES (:user_id, :title, :description, :location, :category, :urgency, :status)";
        
        return $this->executeQuery($sql, [
            'user_id' => $problemData['user_id'],
            'title' => $problemData['title'],
            'description' => $problemData['description'],
            'location' => $problemData['location'],
            'category' => $problemData['category'] ?? 'general',
            'urgency' => $problemData['urgency'] ?? 'medium',
            'status' => $problemData['status'] ?? 'pending'
        ]);
    }

    // ---- Compatibility generic methods (controllers expect these) ----
    // Récupérer tous les enregistrements de la table configurée
    public function getAll() {
        if (empty($this->table)) return [];
        // basic safety: allow only letters, numbers and underscore for table name
        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $this->table);
        $sql = "SELECT * FROM {$table} ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Generic create for a configured table
    public function create($data) {
        if (empty($this->table) || !is_array($data) || empty($data)) return false;
        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $this->table);
        $cols = array_keys($data);
        $placeholders = array_map(function($c){ return ':' . $c; }, $cols);
        $sql = "INSERT INTO {$table} (" . implode(',', $cols) . ") VALUES (" . implode(',', $placeholders) . ")";
        return $this->executeQuery($sql, $data);
    }

    // Generic find by id for configured table
    public function find($id) {
        if (empty($this->table)) return null;
        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $this->table);
        $sql = "SELECT * FROM {$table} WHERE id = :id";
        $stmt = $this->executeQuery($sql, ['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Provide a problems-with-related-details helper expected by controllers
    public function getProblemsWithDetails() {
        $sql = "SELECT p.*, u.name AS reporter_name, c.name AS category_name 
                FROM problems p 
                LEFT JOIN users u ON p.user_id = u.id 
                LEFT JOIN categories c ON p.category_id = c.id 
                ORDER BY p.created_at DESC";
        $stmt = $this->executeQuery($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Mettre à jour le statut d'un problème
    public function updateProblemStatus($id, $status) {
        $sql = "UPDATE problems SET status = :status, updated_at = NOW() WHERE id = :id";
        return $this->executeQuery($sql, [
            'status' => $status,
            'id' => $id
        ]);
    }
    
    // Mettre à jour un problème
    public function updateProblem($id, $problemData) {
        $sql = "UPDATE problems SET title = :title, description = :description, location = :location, 
                category = :category, urgency = :urgency, status = :status 
                WHERE id = :id";
        return $this->executeQuery($sql, [
            'title' => $problemData['title'],
            'description' => $problemData['description'],
            'location' => $problemData['location'],
            'category' => $problemData['category'],
            'urgency' => $problemData['urgency'],
            'status' => $problemData['status'],
            'id' => $id
        ]);
    }
    
    // Supprimer un problème
    public function deleteProblem($id) {
        $sql = "DELETE FROM problems WHERE id = :id";
        return $this->executeQuery($sql, ['id' => $id]);
    }
    
    // Récupérer les problèmes d'un utilisateur
    public function getUserProblems($user_id) {
        $sql = "SELECT * FROM problems WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->executeQuery($sql, ['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Compter les problèmes par statut
    public function getProblemsCountByStatus($status) {
        $sql = "SELECT COUNT(*) as total FROM problems WHERE status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$status]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    // =========================================================================
    // MÉTHODES ADMIN (Dashboard et statistiques) - CORRIGÉES
    // =========================================================================
    
    // Récupérer toutes les statistiques pour le dashboard admin
    public function getDashboardStats() {
        return [
            'total_users' => $this->getTotalUsers(),
            'total_problems' => $this->getTotalProblems(),
            'active_interventions' => $this->getActiveInterventions(),
            'solved_problems' => $this->getSolvedProblems(),
            'pending_problems' => $this->getProblemsCountByStatus('pending'),
            'in_progress_problems' => $this->getProblemsCountByStatus('in_progress')
        ];
    }
    
    // Compter les événements à venir
    public function getUpcomingEventsCount() {
        // Pour l'instant, valeur fixe - à remplacer par la vraie logique plus tard
        return 5;
    }
    
    // Récupérer les données pour les graphiques
    public function getChartData() {
        return [
            'labels' => ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
            'datasets' => [
                [
                    'label' => 'Problèmes signalés',
                    'data' => [12, 18, 15, 21, 23, 19, 17],
                    'borderColor' => '#60a5fa'
                ],
                [
                    'label' => 'Problèmes résolus',
                    'data' => [8, 12, 10, 15, 18, 14, 13],
                    'borderColor' => '#4ade80'
                ]
            ]
        ];
    }
    
    // Récupérer les problèmes récents (CORRIGÉ - sans paramètre LIMIT)
    public function getRecentProblems($limit = 5) {
        $limit = (int)$limit;
        $sql = "SELECT p.*, u.name AS first_name, '' AS last_name 
                FROM problems p 
                LEFT JOIN users u ON p.user_id = u.id 
                ORDER BY p.created_at DESC 
                LIMIT $limit";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Récupérer les utilisateurs récents (CORRIGÉ - sans paramètre LIMIT)
    public function getRecentUsers($limit = 5) {
        $limit = (int)$limit;
        $sql = "SELECT id, email, name AS first_name, '' AS last_name, role, created_at 
                FROM users 
                ORDER BY created_at DESC 
                LIMIT $limit";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // =========================================================================
    // MÉTHODES COMMENT (Gestion des commentaires)
    // =========================================================================
    
    // Récupérer les commentaires d'un problème
    public function getProblemComments($problem_id) {
        $sql = "SELECT c.*, u.name AS first_name, '' AS last_name 
                FROM comments c 
                LEFT JOIN users u ON c.user_id = u.id 
                WHERE c.problem_id = :problem_id 
                ORDER BY c.created_at ASC";
        $stmt = $this->executeQuery($sql, ['problem_id' => $problem_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Ajouter un commentaire
    public function addComment($commentData) {
        $sql = "INSERT INTO comments (problem_id, user_id, content) 
                VALUES (:problem_id, :user_id, :content)";
        
        return $this->executeQuery($sql, [
            'problem_id' => $commentData['problem_id'],
            'user_id' => $commentData['user_id'],
            'content' => $commentData['content']
        ]);
    }
    
    // Supprimer un commentaire
    public function deleteComment($id) {
        $sql = "DELETE FROM comments WHERE id = :id";
        return $this->executeQuery($sql, ['id' => $id]);
    }

    // =========================================================================
    // MÉTHODES SPONSORS
    // =========================================================================

    // Récupérer les sponsors récents
    public function getRecentSponsors($limit = 5) {
        $limit = (int)$limit;
        $sql = "SELECT id, `name`, `type`, `value`, `start_date`, `end_date`, created_at FROM sponsors ORDER BY created_at DESC LIMIT $limit";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Compter le nombre total de sponsors
    public function getTotalSponsors() {
        $sql = "SELECT COUNT(*) as total FROM sponsors";
        $stmt = $this->executeQuery($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($result['total'] ?? 0);
    }

    // Récupérer tous les sponsors (pour le backoffice)
    public function getAllSponsors() {
        $sql = "SELECT id, `name`, `type`, `value`, `start_date`, `end_date`, created_at FROM sponsors ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}