<?php

namespace App\Service;

class DataStore
{
    private static ?array $data = null;
    private static string $filepath;

    public static function init(string $projectDir): void
    {
        self::$filepath = $projectDir . '/data/db.json';
        self::loadData();
    }

    private static function loadData(): void
    {
        if (file_exists(self::$filepath)) {
            self::$data = json_decode(file_get_contents(self::$filepath), true) ?? [];
        } else {
            self::$data = [
                'clients' => [],
                'ateliers' => [],
                'coachings' => [],
                'participer' => [],
            ];
        }
    }

    private static function saveData(): void
    {
        file_put_contents(self::$filepath, json_encode(self::$data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public static function getClients(): array
    {
        return self::$data['clients'] ?? [];
    }

    public static function getAteliers(): array
    {
        $ateliers = self::$data['ateliers'] ?? [];
        $participer = self::$data['participer'] ?? [];
        
        // Compter les inscrits pour chaque atelier
        foreach ($ateliers as &$atelier) {
            $atelier['inscrits'] = count(array_filter($participer, fn($p) => $p['id_atelier'] == $atelier['id_atelier']));
            // Convertir les dates en objets DateTime pour le formattage Twig
            if (is_string($atelier['date_atelier'])) {
                $atelier['date_atelier'] = \DateTime::createFromFormat('Y-m-d', $atelier['date_atelier']);
            }
            if (is_string($atelier['heure_debut'])) {
                $atelier['heure_debut'] = \DateTime::createFromFormat('H:i:s', $atelier['heure_debut']);
            }
        }
        
        return $ateliers;
    }

    public static function getCoachings(): array
    {
        $coachings = self::$data['coachings'] ?? [];
        
        // Convertir les dates en objets DateTime pour le formattage Twig
        foreach ($coachings as &$coaching) {
            if (is_string($coaching['date_coaching'])) {
                $coaching['date_coaching'] = \DateTime::createFromFormat('Y-m-d', $coaching['date_coaching']);
            }
            if (is_string($coaching['heure_debut'])) {
                $coaching['heure_debut'] = \DateTime::createFromFormat('H:i:s', $coaching['heure_debut']);
            }
            if (is_string($coaching['heure_fin'])) {
                $coaching['heure_fin'] = \DateTime::createFromFormat('H:i:s', $coaching['heure_fin']);
            }
        }
        
        return $coachings;
    }

    public static function getClientById(int $id): ?array
    {
        $clients = self::$data['clients'] ?? [];
        return current(array_filter($clients, fn($c) => $c['id_client'] == $id)) ?: null;
    }

    public static function getAtelierById(int $id): ?array
    {
        $ateliers = self::getAteliers();
        return current(array_filter($ateliers, fn($a) => $a['id_atelier'] == $id)) ?: null;
    }

    public static function getAtelierClients(int $atelierId): array
    {
        $participer = self::$data['participer'] ?? [];
        $clients = self::$data['clients'] ?? [];
        $participantIds = array_map(fn($p) => $p['id_client'], array_filter($participer, fn($p) => $p['id_atelier'] == $atelierId));
        
        return array_filter($clients, fn($c) => in_array($c['id_client'], $participantIds));
    }

    public static function getClientCoachings(int $clientId): array
    {
        $coachings = self::$data['coachings'] ?? [];
        return array_filter($coachings, fn($c) => $c['id_client'] == $clientId);
    }

    public static function getClientAteliers(int $clientId): array
    {
        $participer = self::$data['participer'] ?? [];
        $ateliers = self::getAteliers();
        $atelierIds = array_map(fn($p) => $p['id_atelier'], array_filter($participer, fn($p) => $p['id_client'] == $clientId));
        
        return array_filter($ateliers, fn($a) => in_array($a['id_atelier'], $atelierIds));
    }

    public static function getAtelierCapacity(int $atelierId): ?array
    {
        $atelier = self::getAtelierById($atelierId);
        if (!$atelier) {
            return null;
        }

        return [
            'capacite' => $atelier['capacite'],
            'inscrits' => $atelier['inscrits'] ?? 0,
            'places_disponibles' => $atelier['capacite'] - ($atelier['inscrits'] ?? 0),
        ];
    }

    public static function addClient(array $data): int
    {
        $clients = &self::$data['clients'];
        $maxId = count($clients) > 0 ? max(array_column($clients, 'id_client')) : 0;
        
        $newClient = [
            'id_client' => $maxId + 1,
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'telephone' => $data['telephone'] ?? null,
        ];
        
        $clients[] = $newClient;
        self::saveData();
        
        return $newClient['id_client'];
    }

    public static function addAtelierParticipant(int $atelierId, int $clientId): void
    {
        $participer = &self::$data['participer'];
        
        // Vérifier que la combinaison n'existe pas déjà
        if (!in_array(['id_atelier' => $atelierId, 'id_client' => $clientId], $participer, true)) {
            $participer[] = ['id_atelier' => $atelierId, 'id_client' => $clientId];
            self::saveData();
        }
    }

    public static function addCoaching(array $data): int
    {
        $coachings = &self::$data['coachings'];
        $maxId = count($coachings) > 0 ? max(array_column($coachings, 'Id_coaching')) : 0;
        
        $newCoaching = [
            'Id_coaching' => $maxId + 1,
            'date_coaching' => $data['date'],
            'heure_debut' => $data['heure_debut'],
            'heure_fin' => $data['heure_fin'],
            'id_client' => $data['id_client'],
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
        ];
        
        $coachings[] = $newCoaching;
        self::saveData();
        
        return $newCoaching['Id_coaching'];
    }
}
