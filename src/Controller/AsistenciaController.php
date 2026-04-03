<?php

namespace App\Controller;

use App\Entity\Asistencia;
use App\Repository\ClienteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AsistenciaController extends AbstractController
{
    #[Route('/asistencia', name: 'asistencia_scanner')]
    public function scanner(): Response
    {
        return $this->render('asistencia/scanner.html.twig');
    }

    #[Route('/asistencia/registrar', name: 'asistencia_registrar', methods: ['POST'])]
    public function registrar(Request $request, ClienteRepository $clienteRepo, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $token = $data['token'] ?? null;

        if (!$token) {
            return $this->json(['error' => 'Token no proporcionado'], 400);
        }

        $cliente = $clienteRepo->findOneBy(['qr_codigo' => $token]);
        if (!$cliente) {
            return $this->json(['error' => 'Cliente no válido'], 404);
        }

        $hoy = new \DateTime();
        $fechaHoy = $hoy->format('Y-m-d');
        
        // Buscar asistencia de hoy
        $asistenciaHoy = null;
        foreach ($cliente->getAsistencias() as $asistencia) {
            if ($asistencia->getFecha()->format('Y-m-d') === $fechaHoy) {
                $asistenciaHoy = $asistencia;
                break;
            }
        }

        $horaActual = new \DateTime(); // hora actual con segundos

        if (!$asistenciaHoy) {
            // Registrar entrada
            $asistencia = new Asistencia();
            $asistencia->setCliente($cliente);
            $asistencia->setFecha($hoy);
            $asistencia->setHoraEntrada($horaActual);
            $em->persist($asistencia);
            $em->flush();

            return $this->json([
                'mensaje' => "Bienvenido {$cliente->getNombre()} {$cliente->getApellido()}",
                'tipo' => 'entrada'
            ]);
        }

        if ($asistenciaHoy->getHoraSalida() === null) {
            // Registrar salida
            $asistenciaHoy->setHoraSalida($horaActual);
            $em->flush();

            return $this->json([
                'mensaje' => "Gracias por asistir, {$cliente->getNombre()}",
                'tipo' => 'salida'
            ]);
        }

        // Ya tiene entrada y salida
        return $this->json([
            'error' => "Ya registraste entrada y salida hoy",
            'tipo' => 'completo'
        ], 400);
    }
}