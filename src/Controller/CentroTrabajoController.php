<?php

namespace App\Controller;

use App\Entity\CentroTrabajo;
use App\Form\CentroTrabajoType;
use App\Repository\CentroTrabajoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/centro/trabajo')]
final class CentroTrabajoController extends AbstractController
{
    #[Route(name: 'app_centro_trabajo_index', methods: ['GET'])]
    public function index(CentroTrabajoRepository $centroTrabajoRepository): Response
    {
        return $this->render('centro_trabajo/index.html.twig', [
            'centro_trabajos' => $centroTrabajoRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_centro_trabajo_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $centroTrabajo = new CentroTrabajo();
        $form = $this->createForm(CentroTrabajoType::class, $centroTrabajo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($centroTrabajo);
            $entityManager->flush();

            return $this->redirectToRoute('app_centro_trabajo_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('centro_trabajo/new.html.twig', [
            'centro_trabajo' => $centroTrabajo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_centro_trabajo_show', methods: ['GET'])]
    public function show(CentroTrabajo $centroTrabajo): Response
    {
        return $this->render('centro_trabajo/show.html.twig', [
            'centro_trabajo' => $centroTrabajo,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_centro_trabajo_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, CentroTrabajo $centroTrabajo, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CentroTrabajoType::class, $centroTrabajo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_centro_trabajo_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('centro_trabajo/edit.html.twig', [
            'centro_trabajo' => $centroTrabajo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_centro_trabajo_delete', methods: ['POST'])]
    public function delete(Request $request, CentroTrabajo $centroTrabajo, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$centroTrabajo->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($centroTrabajo);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_centro_trabajo_index', [], Response::HTTP_SEE_OTHER);
    }
}
