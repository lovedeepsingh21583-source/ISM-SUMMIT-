<?php

namespace App\Controller;

use App\Entity\Guest;
use App\Form\GuestType;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\PdfService;
use App\Service\QrCodeService;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class RegistrationController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        $guest = new Guest();
        $form = $this->createForm(GuestType::class, $guest);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $guest->setTicketNumber('ISM-' . strtoupper(uniqid()));
            $guest->setRegisteredAt(new \DateTimeImmutable());
            $em->persist($guest);
            $em->flush();

            return $this->redirectToRoute('app_success', [
                'id' => $guest->getId()
            ]);
        }

        return $this->render('registration/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/success/{id}', name: 'app_success')]
    public function success(Guest $guest): Response
    {
        return $this->render('registration/success.html.twig', [
            'guest' => $guest,
        ]);
    }
#[Route('/ticket/{id}/pdf', name: 'app_pdf_ticket')]
    public function downloadTicket(
        Guest $guest,
        PdfService $pdfService,
        QrCodeService $qrCodeService
    ): HttpResponse {
        $qrCode = $qrCodeService->generateQrCode($guest->getTicketNumber());
        $pdf = $pdfService->generateTicket($guest, $qrCode);

        return new HttpResponse($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="ticket-' . $guest->getTicketNumber() . '.pdf"',
        ]);
    }}
