<?php

namespace App\Controller;

use App\Repository\RegistroJornadaRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class ResumenController extends AbstractController
{
    #[Route('/resumen', name: 'app_resumen', methods: ['GET'])]
    public function index(
        Request $request,
        RegistroJornadaRepository $registroRepository,
        UserRepository $userRepository
    ): Response {
        $desdeStr = $request->query->get(
            'desde',
            (new \DateTimeImmutable('first day of this month'))->format('Y-m-d')
        );
        $hastaStr = $request->query->get(
            'hasta',
            (new \DateTimeImmutable('today'))->format('Y-m-d')
        );
        $empleadoId = $request->query->get('empleado');

        $desde = \DateTimeImmutable::createFromFormat('!Y-m-d', $desdeStr)
            ?: new \DateTimeImmutable('first day of this month');
        $hasta = \DateTimeImmutable::createFromFormat('!Y-m-d', $hastaStr)
            ?: new \DateTimeImmutable('today');

        if ($hasta < $desde) {
            [$desde, $hasta] = [$hasta, $desde];
        }

        $empleado = null;
        if ($empleadoId) {
            $empleado = $userRepository->find((int) $empleadoId);
        }

        $registros = $registroRepository->findParaResumen(
            $empleado,
            $desde,
            $hasta->modify('+1 day')
        );

        $filas = [];
        $totalSegundos = 0;
        $totalConSalida = 0;

        foreach ($registros as $registro) {
            $segundos = null;

            if ($registro->getSalida() !== null) {
                $segundos = $registro->getSalida()->getTimestamp()
                    - $registro->getEntrada()->getTimestamp();

                if ($segundos < 0) {
                    $segundos = 0;
                }

                $totalSegundos += $segundos;
                $totalConSalida++;
            }

            $filas[] = [
                'registro' => $registro,
                'segundos' => $segundos,
            ];
        }

        return $this->render('resumen/index.html.twig', [
            'filas' => $filas,
            'empleados' => $userRepository->findBy([], ['email' => 'ASC']),
            'empleadoSeleccionado' => $empleado,
            'desde' => $desde,
            'hasta' => $hasta,
            'totalHoras' => $this->formatearHoras($totalSegundos),
            'totalRegistros' => count($registros),
            'totalConSalida' => $totalConSalida,
        ]);
    }

    private function formatearHoras(int $segundos): string
    {
        $horas = intdiv($segundos, 3600);
        $minutos = intdiv($segundos % 3600, 60);

        return sprintf('%dh %02dm', $horas, $minutos);
    }
}