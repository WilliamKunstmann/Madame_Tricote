<?php

namespace App\Service;

use PDO;

class ReservationHandler
{
    private PDO $pdo;

    public function __construct()
    {
        try {
            $this->pdo = new PDO(
                'mysql:host=127.0.0.1;dbname=reservation_coaching;charset=utf8mb4',
                'root',
                '',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ]
            );
        } catch (\PDOException $e) {
            throw new \Exception('Database connection error: ' . $e->getMessage());
        }
    }

    /**
     * Handle reservation form submission
     */
    public function handleReservation($data, $type = 'coaching')
    {
        try {
            $this->pdo->beginTransaction();

            // 1. Insert or get client
            $clientId = $this->handleClient($data);

            // 2. Handle reservation based on type
            if ($type === 'coaching') {
                $this->handleCoachingReservation($clientId, $data);
            } elseif ($type === 'atelier') {
                $this->handleAtelierReservation($clientId, $data);
            }

            $this->pdo->commit();

            return [
                'success' => true,
                'message' => 'Réservation confirmée',
                'clientId' => $clientId
            ];
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return [
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Insert or retrieve client
     */
    private function handleClient($data): int
    {
        $nom = $data['nom'] ?? '';
        $prenom = $data['prenom'] ?? '';
        $email = $data['email'] ?? '';
        $telephone = $data['telephone'] ?? null;

        // Check if client already exists
        $stmt = $this->pdo->prepare('SELECT id_client FROM client WHERE email = ?');
        $stmt->execute([$email]);
        $existing = $stmt->fetch();

        if ($existing) {
            return $existing['id_client'];
        }

        // Insert new client
        $stmt = $this->pdo->prepare(
            'INSERT INTO client (nom, prenom, email, telephone) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$nom, $prenom, $email, $telephone]);

        return $this->pdo->lastInsertId();
    }

    /**
     * Handle coaching reservation
     */
    private function handleCoachingReservation($clientId, $data): void
    {
        $date = $data['date'] ?? null;
        $time = $data['time'] ?? null;
        $forfait = $data['forfait'] ?? null;
        $payNow = $data['payNow'] ?? false;

        if (!$date || !$time) {
            throw new \Exception('Date et heure requises pour le coaching');
        }

        // Parse time (format: HH:MM)
        $heure_debut = $time;
        $heure_fin = date('H:i', strtotime($time) + 7200); // +2 hours

        // Check if time slot exists
        $stmt = $this->pdo->prepare(
            'SELECT id_coaching FROM coaching WHERE date_coaching = ? AND heure_debut = ?'
        );
        $stmt->execute([$date, $heure_debut]);
        $coaching = $stmt->fetch();

        $coachingId = null;

        if ($coaching) {
            $coachingId = $coaching['id_coaching'];
        } else {
            // Create coaching slot
            $stmt = $this->pdo->prepare(
                'INSERT INTO coaching (date_coaching, heure_debut, heure_fin) VALUES (?, ?, ?)'
            );
            $stmt->execute([$date, $heure_debut, $heure_fin]);
            $coachingId = $this->pdo->lastInsertId();
        }

        // Insert reservation
        $stmt = $this->pdo->prepare(
            'INSERT INTO reservation (type_reservation, id_client, id_coaching, date_reservation) 
             VALUES (?, ?, ?, NOW())'
        );
        $stmt->execute(['coaching', $clientId, $coachingId]);

        // TODO: Handle payment if payNow is true
        if ($payNow) {
            // Stripe payment processing would go here
        }
    }

    /**
     * Handle atelier reservation
     */
    private function handleAtelierReservation($clientId, $data): void
    {
        $date = $data['date'] ?? null;

        if (!$date) {
            throw new \Exception('Date et heure requises pour l\'atelier');
        }

        // Parse datetime-local format (YYYY-MM-DDTHH:MM)
        $parts = explode('T', $date);
        if (count($parts) !== 2) {
            throw new \Exception('Format de date invalide');
        }

        $dateOnly = $parts[0];
        $timeOnly = $parts[1];

        // Check if atelier slot exists
        $stmt = $this->pdo->prepare(
            'SELECT id_atelier FROM atelier WHERE date_atelier = ? AND heure_debut = ?'
        );
        $stmt->execute([$dateOnly, $timeOnly . ':00']);
        $atelier = $stmt->fetch();

        $atelierId = null;

        if ($atelier) {
            $atelierId = $atelier['id_atelier'];
        } else {
            // Create atelier slot (2 hours duration)
            $heure_fin = date('H:i', strtotime($timeOnly) + 7200);
            $stmt = $this->pdo->prepare(
                'INSERT INTO atelier (titre, date_atelier, heure_debut, heure_fin, capacite) 
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute(['Atelier Tricot', $dateOnly, $timeOnly . ':00', $heure_fin, 4]);
            $atelierId = $this->pdo->lastInsertId();
        }

        // Insert reservation
        $stmt = $this->pdo->prepare(
            'INSERT INTO reservation (type_reservation, id_client, id_atelier, date_reservation) 
             VALUES (?, ?, ?, NOW())'
        );
        $stmt->execute(['atelier', $clientId, $atelierId]);
    }

    /**
     * Get available time slots for coaching
     */
    public function getAvailableCoachingTimes($date)
    {
        // Define available times (can be configured)
        $times = ['10:00', '14:00', '16:00', '18:00'];
        $available = [];

        foreach ($times as $time) {
            $stmt = $this->pdo->prepare(
                'SELECT COUNT(*) as count FROM reservation 
                 WHERE id_coaching IN (
                    SELECT id_coaching FROM coaching 
                    WHERE date_coaching = ? AND heure_debut = ?
                 )'
            );
            $stmt->execute([$date, $time]);
            $result = $stmt->fetch();

            if ($result['count'] == 0) {
                $available[] = $time;
            }
        }

        return $available;
    }

    /**
     * Get all reservations for a specific date
     */
    public function getReservationsByDate($date)
    {
        $stmt = $this->pdo->prepare(
            'SELECT r.*, c.nom, c.prenom, c.email, 
                    co.date_coaching, co.heure_debut, co.heure_fin,
                    a.titre, a.date_atelier, a.heure_debut as atelier_debut, a.heure_fin as atelier_fin
             FROM reservation r
             JOIN client c ON r.id_client = c.id_client
             LEFT JOIN coaching co ON r.id_coaching = co.id_coaching
             LEFT JOIN atelier a ON r.id_atelier = a.id_atelier
             WHERE DATE(r.date_reservation) = ?
             ORDER BY r.date_reservation DESC'
        );
        $stmt->execute([$date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
