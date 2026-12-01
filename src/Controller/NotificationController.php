<?php

namespace App\Controller;

use App\Repository\NotificationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class NotificationController extends AbstractController
{
    #[Route('/notifications', name: 'app_notification')]
    public function liste(NotificationRepository $notifications): Response
    {
        return $this->render('notification/list.html.twig', [
            'notifications' => $notifications->findBy(['destinataire' => $this->getUser()], ['dateCreation' => 'DESC']),
        ]);
    }

    #[Route('/notifications/{id}/lire', name: 'app_notification_lire', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function lire(
        int $id,
        Request $request,
        NotificationRepository $notifications,
        EntityManagerInterface $entityManager
    ): Response {
        $notification = $notifications->findOneBy(['id' => $id, 'destinataire' => $this->getUser()]);
        if (!$notification) {
            throw $this->createNotFoundException('Notification introuvable.');
        }
        if (!$this->isCsrfTokenValid('lire_notification_' . $id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if (!$notification->isLue()) {
            $notification->setDateLecture(new \DateTimeImmutable());
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_notification');
    }
}
