<?php

namespace App\Controller;

use App\Service\Database;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ReservationController extends AbstractController
{
    #[Route('/reservation', name: 'reservation')]
    public function index(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $pdo = Database::getConnection();

            $stmt = $pdo->prepare("
                INSERT INTO client (nom, prenom, email, telephone)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $request->request->get('nom'),
                $request->request->get('prenom'),
                $request->request->get('email'),
                $request->request->get('telephone'),
            ]);

            return $this->redirectToRoute('reservation');
        }

        return $this->render('reservation/index.html.twig');
    }
}
