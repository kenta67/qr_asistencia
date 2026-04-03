<?php

namespace App\Controller;

use App\Entity\Cliente;
use App\Form\ClienteType;
use Doctrine\ORM\EntityManagerInterface;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Uid\Uuid;

class ClienteController extends AbstractController
{
    #[Route('/cliente/nuevo', name: 'cliente_nuevo')]
    public function nuevo(Request $request, EntityManagerInterface $em): Response
    {
        $cliente = new Cliente();
        $form = $this->createForm(ClienteType::class, $cliente);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Generar token único para el QR
            $token = Uuid::v4()->toRfc4122();
            $cliente->setQrCodigo($token);
            $cliente->setEstado(1);
            
            $em->persist($cliente);
            $em->flush();

            // Redirigir a la página que muestra el QR
            return $this->redirectToRoute('cliente_qr_show', ['id' => $cliente->getId()]);
        }

        return $this->render('cliente/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/cliente/{id}/qr', name: 'cliente_qr_show')]
    public function showQr(Cliente $cliente): Response
    {
        return $this->render('cliente/success.html.twig', [
            'cliente' => $cliente,
        ]);
    }

    #[Route('/cliente/{id}/qr-image', name: 'cliente_qr_image')]
    public function qrImage(Cliente $cliente): Response
    {
        // Construir la URL que se codificará en el QR (apunta al escáner)
        $qrUrl = $this->generateUrl('asistencia_scanner', [], UrlGeneratorInterface::ABSOLUTE_URL);
        $qrData = $qrUrl.'?token='.rawurlencode((string) $cliente->getQrCodigo());

        $builder = new Builder(writer: new PngWriter());
        $result = $builder->build(
            data: $qrData,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        );

        return new Response($result->getString(), 200, ['Content-Type' => $result->getMimeType()]);
    }
}