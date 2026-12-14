<?php

namespace App\Controller;

use App\Entity\RegistroJornada;
use App\Entity\User;
use App\Repository\CentroTrabajoRepository;
use App\Repository\RegistroJornadaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FicharController extends AbstractController
{
    #[Route('/fichar', name: 'app_fichar', methods: ['GET'])]
    public function index(RegistroJornadaRepository $registros, CentroTrabajoRepository $centros): Response
    {
        $user = $this->getUser();
        $inicio = new \DateTimeImmutable('today', new \DateTimeZone('Europe/Madrid'));
        $fin = $inicio->modify('+1 day');

        return $this->render('fichar/index.html.twig', [
            'hoy' => $inicio,
            'abierto' => $registros->findOneBy(['empleado' => $user, 'salida' => null], ['entrada' => 'DESC']),
            'ultimos' => $registros->delDia($user, $inicio, $fin),
            'centros' => $centros->findAll(),
        ]);
    }

    #[Route('/fichar/entrada', name: 'app_fichar_entrada', methods: ['POST'])]
    public function entrada(
        Request $request,
        EntityManagerInterface $em,
        RegistroJornadaRepository $registros,
        CentroTrabajoRepository $centros
    ): Response {
        if (!$this->isCsrfTokenValid('fichar', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        if ($registros->findOneBy(['empleado' => $user, 'salida' => null])) {
            $this->addFlash('warning', 'Ya tienes una jornada abierta.');
            return $this->redirectToRoute('app_fichar');
        }

        $centro = $centros->find($request->request->getInt('centro'));
        if (!$centro) {
            $this->addFlash('danger', 'Selecciona un centro.');
            return $this->redirectToRoute('app_fichar');
        }

        $registro = new RegistroJornada();
        $registro->setEmpleado($user);
        $registro->setCentro($centro);
        $registro->setEntrada(new \DateTimeImmutable('now', new \DateTimeZone('Europe/Madrid')));

        $em->persist($registro);
        $em->flush();

        $this->addFlash('success', 'Entrada registrada.');
        return $this->redirectToRoute('app_fichar');
    }

    #[Route('/fichar/salida', name: 'app_fichar_salida', methods: ['POST'])]
    public function salida(
        Request $request,
        EntityManagerInterface $em,
        RegistroJornadaRepository $registros
    ): Response {
        if (!$this->isCsrfTokenValid('fichar', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $abierto = $registros->findOneBy(['empleado' => $this->getUser(), 'salida' => null], ['entrada' => 'DESC']);
        if (!$abierto) {
            $this->addFlash('warning', 'No tienes ninguna jornada abierta.');
            return $this->redirectToRoute('app_fichar');
        }

        $abierto->setSalida(new \DateTimeImmutable('now', new \DateTimeZone('Europe/Madrid')));
        $em->flush();

        $this->addFlash('success', 'Salida registrada.');
        return $this->redirectToRoute('app_fichar');
    }
}
