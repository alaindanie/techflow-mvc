<?php
// app/models/ParticipantModel.php

class ParticipantModel {
    private $db;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        require_once __DIR__ . '/../config/database.php';
        try {
            $this->db = new PDO(
                "mysql:host=" . DatabaseConfig::$host . ";dbname=" . DatabaseConfig::$dbname,
                DatabaseConfig::$username,
                DatabaseConfig::$password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
            $this->db->exec("SET NAMES utf8");
        } catch (PDOException $e) {
            throw new Exception("Erreur DB participants : " . $e->getMessage());
        }
    }

    // --- Méthodes CRUD ---
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM participants ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM participants WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM participants WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($data) {
        // Vérifier unicité email
        if ($this->findByEmail($data['email'] ?? '')) {
            throw new Exception("Email déjà utilisé");
        }

        $sql = "INSERT INTO participants (name, email, metier, tel, date_inscription, statut, created_at) 
                VALUES (:name, :email, :metier, :tel, :date_inscription, :statut, NOW())";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            ':name' => $data['name'] ?? '',
            ':email' => $data['email'] ?? '',
            ':metier' => $data['metier'] ?? 'citoyen',
            ':tel' => $data['tel'] ?? null,
            ':date_inscription' => $data['date_inscription'] ?? null,
            ':statut' => $data['statut'] ?? 'actif'
        ]);
        if (!$ok) return 0;
        return (int)$this->db->lastInsertId();
    }

    public function update($id, $data) {
        // Vérifier unicité email (si changé)
        if (!empty($data['email'])) {
            $existing = $this->db->prepare("SELECT id FROM participants WHERE email = ? AND id != ?");
            $existing->execute([$data['email'], $id]);
            if ($existing->fetch()) {
                throw new Exception("Email déjà utilisé par un autre participant");
            }
        }

        $sql = "UPDATE participants 
                SET name = COALESCE(:name, name),
                    email = COALESCE(:email, email),
                    metier = COALESCE(:metier, metier),
                    tel = :tel,
                    date_inscription = :date_inscription,
                    statut = COALESCE(:statut, statut)
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'] ?? null,
            ':email' => $data['email'] ?? null,
            ':metier' => $data['metier'] ?? null,
            ':tel' => $data['tel'] ?? null,
            ':date_inscription' => $data['date_inscription'] ?? null,
            ':statut' => $data['statut'] ?? null
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM participants WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // --- Statistiques ---
    
    public function countTotal() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM participants");
        return (int)$stmt->fetchColumn();
    }

    public function getRecent($limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM participants ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}