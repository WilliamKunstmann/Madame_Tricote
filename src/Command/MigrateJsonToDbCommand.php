<?php

namespace App\Command;

use App\Entity\Atelier;
use App\Entity\Client;
use App\Entity\Coaching;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:migrate-json-to-db', description: 'Migrate data from JSON file to database')]
class MigrateJsonToDbCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $projectDir = $this->getApplication()->getKernel()->getProjectDir();
        $dataPath = $projectDir . '/data/db.json';

        if (!file_exists($dataPath)) {
            $output->writeln('<error>Data file not found at ' . $dataPath . '</error>');
            return Command::FAILURE;
        }

        $data = json_decode(file_get_contents($dataPath), true);

        // Migrate clients
        $output->writeln('Migrating clients...');
        $clients = [];
        foreach ($data['clients'] ?? [] as $clientData) {
            $client = new Client();
            $client->setNom($clientData['nom']);
            $client->setPrenom($clientData['prenom']);
            $client->setEmail($clientData['email']);
            $client->setTelephone($clientData['telephone'] ?? null);
            
            $this->em->persist($client);
            $clients[$clientData['id_client']] = $client;
        }
        $this->em->flush();
        $output->writeln('<info>✓ ' . count($clients) . ' clients imported</info>');

        // Migrate ateliers
        $output->writeln('Migrating ateliers...');
        $ateliers = [];
        foreach ($data['ateliers'] ?? [] as $atelierData) {
            $atelier = new Atelier();
            $atelier->setTitre($atelierData['titre']);
            $atelier->setDateAtelier(new \DateTime($atelierData['date_atelier']));
            $atelier->setHeureDebut(new \DateTime($atelierData['heure_debut']));
            $atelier->setHeureFin($atelierData['heure_fin']);
            $atelier->setCapacite($atelierData['capacite']);
            
            $this->em->persist($atelier);
            $ateliers[$atelierData['id_atelier']] = $atelier;
        }
        $this->em->flush();
        $output->writeln('<info>✓ ' . count($ateliers) . ' ateliers imported</info>');

        // Migrate participations
        $output->writeln('Migrating participations...');
        foreach ($data['participer'] ?? [] as $participation) {
            $clientId = $participation['id_client'];
            $atelierID = $participation['id_atelier'];
            
            if (isset($clients[$clientId]) && isset($ateliers[$atelierID])) {
                $clients[$clientId]->addAtelier($ateliers[$atelierID]);
            }
        }
        $this->em->flush();
        $output->writeln('<info>✓ Participations linked</info>');

        // Migrate coachings
        $output->writeln('Migrating coachings...');
        foreach ($data['coachings'] ?? [] as $coachingData) {
            $coaching = new Coaching();
            $coaching->setDateCoaching(new \DateTime($coachingData['date_coaching']));
            $coaching->setHeureDebut(new \DateTime($coachingData['heure_debut']));
            $coaching->setHeureFin(new \DateTime($coachingData['heure_fin']));
            
            $clientId = $coachingData['id_client'];
            if (isset($clients[$clientId])) {
                $coaching->setIdClient($clients[$clientId]);
            }
            
            $this->em->persist($coaching);
        }
        $this->em->flush();
        $output->writeln('<info>✓ Coachings imported</info>');

        $output->writeln('<info>Migration completed successfully!</info>');
        return Command::SUCCESS;
    }
}
