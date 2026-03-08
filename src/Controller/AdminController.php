<?php

namespace App\Controller;

use App\Repository\AtelierRepository;
use App\Repository\ClientRepository;
use App\Repository\CoachingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminController extends AbstractController
{
    #[Route('/', name: 'app_admin')]
    #[Route('/dashboard', name: 'dashboard')]
    public function index(
        ClientRepository $clientRepo,
        AtelierRepository $atelierRepo,
        CoachingRepository $coachingRepo
    ): Response {
        $clients = $clientRepo->findAll();
        $ateliers = $atelierRepo->findAll();
        $coachings = $coachingRepo->findAll();

        return $this->render('admin/index.html.twig', [
            'clients' => $clients,
            'ateliers' => $ateliers,
            'coachings' => $coachings,
        ]);
    }

    #[Route('/client/{id}', name: 'client_detail')]
    public function clientDetail(int $id, ClientRepository $clientRepo): Response
    {
        $client = $clientRepo->find($id);
        if (!$client) {
            throw $this->createNotFoundException('Client not found');
        }

        // Get ateliers and coachings from the client entity relations
        $ateliers = $client->getAteliers()->toArray();
        $coachings = $client->getCoachings()->toArray();

        return $this->render('admin/client_detail.html.twig', [
            'client' => $client,
            'ateliers' => $ateliers,
            'coachings' => $coachings,
        ]);
    }

    #[Route('/atelier/{id}', name: 'atelier_detail')]
    public function atelierDetail(int $id, AtelierRepository $atelierRepo): Response
    {
        $atelier = $atelierRepo->find($id);
        if (!$atelier) {
            throw $this->createNotFoundException('Atelier not found');
        }

        // Get clients from the atelier entity relation
        $clients = $atelier->getClients()->toArray();

        return $this->render('admin/atelier_detail.html.twig', [
            'atelier' => $atelier,
            'clients' => $clients,
        ]);
    }
}
