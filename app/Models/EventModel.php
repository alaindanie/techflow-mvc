<?php
// app/models/EventModel.php

class EventModel {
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
            throw new Exception("Erreur DB événements : " . $e->getMessage());
        }
    }

    // --- Méthodes CRUD ---
    
    public function getAll() {
        try {
            $sql = "SELECT e.*, 
                       COALESCE(ep.cnt, 0) AS participant_count,
                       COALESCE(ep.names_list, '') AS users_list
                FROM events e
                LEFT JOIN (
                    SELECT p.event_id, 
                           COUNT(*) AS cnt, 
                           GROUP_CONCAT(par.name SEPARATOR ' | ') AS names_list
                    FROM participant_events p
                    JOIN participants par ON par.id = p.participant_id
                    GROUP BY p.event_id
                ) ep ON ep.event_id = e.id
                ORDER BY e.event_date DESC, e.id DESC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            // Fallback: participant_events or participants table may be missing.
            // Return events without participant aggregation to avoid breaking the pages.
            try {
                $stmt = $this->db->query("SELECT * FROM events ORDER BY event_date DESC, id DESC");
                $rows = $stmt->fetchAll();
                // normalize fields expected by views
                foreach ($rows as &$r) { $r['participant_count'] = 0; $r['users_list'] = ''; }
                unset($r);
                return $rows;
            } catch (\Exception $e2) {
                // last-resort: return empty array
                return [];
            }
        }
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        // Ajouter la colonne capacity si elle n'existe pas
        try {
            $this->db->exec("ALTER TABLE events ADD COLUMN IF NOT EXISTS capacity INT DEFAULT NULL");
        } catch (Exception $e) {}

        $sql = "INSERT INTO events (title, description, location, event_date, created_by, capacity, created_at) 
                VALUES (:title, :description, :location, :event_date, :created_by, :capacity, NOW())";
        // Prevent obvious duplicates (same title + date + location)
        try {
            $dup = $this->findByUnique($data['title'] ?? '', $data['event_date'] ?? null, $data['location'] ?? '');
            if ($dup) {
                return $dup['id'];
            }
        } catch (Exception $e) {}

        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            ':title' => $data['title'] ?? '',
            ':description' => $data['description'] ?? null,
            ':location' => $data['location'] ?? '',
            ':event_date' => $data['event_date'] ?? null,
            ':created_by' => $data['created_by'] ?? null,
            ':capacity' => isset($data['capacity']) ? $data['capacity'] : null
        ]);
        return $result ? $this->db->lastInsertId() : false;
    }

    public function findByUnique($title, $event_date = null, $location = ''){
        $sql = "SELECT * FROM events WHERE title = :title";
        $params = [':title' => $title];
        if (!empty($event_date)){
            $sql .= " AND event_date = :event_date";
            $params[':event_date'] = $event_date;
        }
        if ($location !== ''){
            $sql .= " AND location = :location";
            $params[':location'] = $location;
        }
        $sql .= " LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];

        foreach (['title', 'description', 'location', 'event_date'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = :$field";
                $params[":$field"] = $data[$field];
            }
        }

        if (empty($fields)) return false;

        $sql = "UPDATE events SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute($params);

        // Gérer capacity séparément
        if (array_key_exists('capacity', $data)) {
            try {
                $this->db->exec("ALTER TABLE events ADD COLUMN IF NOT EXISTS capacity INT DEFAULT NULL");
                $stmt2 = $this->db->prepare("UPDATE events SET capacity = :capacity WHERE id = :id");
                $stmt2->execute([':capacity' => $data['capacity'], ':id' => $id]);
            } catch (Exception $e) {}
        }

        return $result;
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM events WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // --- Méthodes utilitaires ---
    
    public function countTotal() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM events");
        return (int)$stmt->fetchColumn();
    }

    public function getUpcomingCount() {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM events WHERE event_date > NOW()");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}