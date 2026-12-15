<?php

namespace App\Controller;

use App\Entity\Etat;
use App\Entity\Ticket;
use App\Form\AdminTicketType;
use App\Repository\TicketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Constraints\NotNull;

final class TicketController extends AbstractController
{
    #[Route('/tickets', name: 'app_ticket_index', methods: ['GET'])]
    public function index(TicketRepository $ticketRepository): Response
    {
        if (!$this->isGranted('ROLE_ADMIN') && !$this->isGranted('ROLE_STAFF')) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('ticket/index.html.twig', [
            'tickets' => $ticketRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/tickets/{id}', name: 'app_ticket_show', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function show(
        Ticket $ticket,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $estAdmin = $this->isGranted('ROLE_ADMIN');

        if (!$estAdmin && !$this->isGranted('ROLE_STAFF')) {
            throw $this->createAccessDeniedException();
        }

        $formulaireEtat = null;

        if ($estAdmin || $ticket->getDateCloture() === null) {
            $choix = $entityManager->getRepository(Etat::class)->findBy([], ['nom' => 'ASC']);

            if (!$estAdmin) {
                $choix = array_filter(
                    $choix,
                    static fn (Etat $etat): bool => $etat->getCode() !== 'ferme',
                );
            }

            $formulaire = $this->createFormBuilder(['etat' => $ticket->getEtat()])
                ->add('etat', EntityType::class, [
                    'class' => Etat::class,
                    'choices' => $choix,
                    'choice_label' => 'nom',
                    'label' => 'Nouvel état',
                    'constraints' => [new NotNull(message: 'Choisis un état.')],
                ])
                ->getForm();

            $formulaire->handleRequest($request);

            if ($formulaire->isSubmitted() && $formulaire->isValid()) {
                $ticket->setEtat($formulaire->get('etat')->getData());
                $this->actualiserDateCloture($ticket);
                $entityManager->flush();

                return $this->redirectToRoute(
                    'app_ticket_show',
                    ['id' => $ticket->getId()],
                    Response::HTTP_SEE_OTHER,
                );
            }

            $formulaireEtat = $formulaire->createView();
        }

        return $this->render('ticket/show.html.twig', [
            'ticket' => $ticket,
            'formulaireEtat' => $formulaireEtat,
        ]);
    }

    #[Route('/tickets/nouveau', name: 'app_ticket_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $ticket = new Ticket();
        $ticket->setDateOuverture(new \DateTimeImmutable());

        return $this->traiterFormulaireAdmin($ticket, $request, $entityManager, 'Créer un ticket');
    }

    #[Route('/tickets/{id}/modifier', name: 'app_ticket_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(
        Ticket $ticket,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        return $this->traiterFormulaireAdmin($ticket, $request, $entityManager, 'Modifier le ticket');
    }

    private function traiterFormulaireAdmin(
        Ticket $ticket,
        Request $request,
        EntityManagerInterface $entityManager,
        string $titre,
    ): Response {
        $formulaire = $this->createForm(AdminTicketType::class, $ticket);
        $formulaire->handleRequest($request);

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            $this->actualiserDateCloture($ticket);
            $entityManager->persist($ticket);
            $entityManager->flush();

            return $this->redirectToRoute(
                'app_ticket_show',
                ['id' => $ticket->getId()],
                Response::HTTP_SEE_OTHER,
            );
        }

        return $this->render('ticket/admin_form.html.twig', [
            'formulaire' => $formulaire->createView(),
            'titre' => $titre,
        ]);
    }

    private function actualiserDateCloture(Ticket $ticket): void
    {
        if ($ticket->getEtat()?->getCode() === 'ferme') {
            $ticket->setDateCloture($ticket->getDateCloture() ?? new \DateTimeImmutable());

            return;
        }

        $ticket->setDateCloture(null);
    }
}