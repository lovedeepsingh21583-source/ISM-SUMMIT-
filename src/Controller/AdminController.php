<?php

namespace App\Controller;

use App\Entity\Guest;
use App\Repository\GuestRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('/', name: 'app_admin')]
    public function index(GuestRepository $guestRepository, Request $request): Response
    {
        $sortField = $request->query->get('sort', 'id');
        $sortOrder = $request->query->get('order', 'ASC');

        $guests = $guestRepository->findBy([], [$sortField => $sortOrder]);

        return $this->render('admin/index.html.twig', [
            'guests' => $guests,
            'sortField' => $sortField,
            'sortOrder' => $sortOrder,
        ]);
    }

    #[Route('/delete/{id}', name: 'app_admin_delete')]
    public function delete(Guest $guest, EntityManagerInterface $em): Response
    {
        $em->remove($guest);
        $em->flush();

        $this->addFlash('success', 'Guest deleted successfully!');
        return $this->redirectToRoute('app_admin');
    }

    #[Route('/view/{id}', name: 'app_admin_view')]
    public function view(Guest $guest): Response
    {
        return $this->render('admin/view.html.twig', [
            'guest' => $guest,
        ]);
    }
}