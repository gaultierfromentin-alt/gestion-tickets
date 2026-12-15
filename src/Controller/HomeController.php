<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Form\TicketType;
use App\Repository\EtatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        Request $request,
        EtatRepository $etatRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $ticket = new Ticket();
        $formulaire = $this->createForm(TicketType::class, $ticket);
        $formulaire->handleRequest($request);

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            $etatNouveau = $etatRepository->findOneBy(['code' => 'nouveau']);

            if ($etatNouveau === null) {
                throw new \LogicException('Aucun état avec le code « nouveau » dans la base.');
            }

            $ticket->setEtat($etatNouveau);
            $ticket->setDateOuverture(new \DateTimeImmutable());

            $entityManager->persist($ticket);
            $entityManager->flush();

            return $this->redirectToRoute('app_home');
        }

        return $this->render('home/index.html.twig', [
            'formulaire' => $formulaire->createView(),
        ]);
    }
}