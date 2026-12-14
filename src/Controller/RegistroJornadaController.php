<?php

namespace App\Controller;

use App\Entity\RegistroJornada;
use App\Form\RegistroJornadaType;
use App\Repository\RegistroJornadaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/registro/jornada')]
final class RegistroJornadaController extends AbstractController
{
    #[Route(name: 'app_registro_jornada_index', methods: ['GET'])]
    public function index(RegistroJornadaRepository $registroJornadaRepository): Response
    {
        return $this->render('registro_jornada/index.html.twig', [
            'registro_jornadas' => $registroJornadaRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_registro_jornada_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $registroJornada = new RegistroJornada();
        $form = $this->createForm(RegistroJornadaType::class, $registroJornada);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($registroJornada);
            $entityManager->flush();

            return $this->redirectToRoute('app_registro_jornada_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('registro_jornada/new.html.twig', [
            'registro_jornada' => $registroJornada,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_registro_jornada_show', methods: ['GET'])]
    public function show(RegistroJornada $registroJornada): Response
    {
        return $this->render('registro_jornada/show.html.twig', [
            'registro_jornada' => $registroJornada,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_registro_jornada_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, RegistroJornada $registroJornada, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(RegistroJornadaType::class, $registroJornada);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_registro_jornada_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('registro_jornada/edit.html.twig', [
            'registro_jornada' => $registroJornada,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_registro_jornada_delete', methods: ['POST'])]
    public function delete(Request $request, RegistroJornada $registroJornada, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$registroJornada->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($registroJornada);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_registro_jornada_index', [], Response::HTTP_SEE_OTHER);
    }
}
