<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\EmpleadoType;
use App\Repository\RegistroJornadaRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/empleado')]
#[IsGranted('ROLE_ADMIN')]
class EmpleadoController extends AbstractController
{
    #[Route('', name: 'app_empleado_index', methods: ['GET'])]
    public function index(UserRepository $userRepository): Response
    {
        return $this->render('empleado/index.html.twig', [
            'empleados' => $userRepository->findBy([], ['email' => 'ASC']),
        ]);
    }

    #[Route('/nuevo', name: 'app_empleado_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): Response {
        $empleado = new User();
        $form = $this->createForm(EmpleadoType::class, $empleado);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $password = $form->get('plainPassword')->getData();
            $empleado->setPassword($hasher->hashPassword($empleado, $password));

            $esAdmin = $form->get('esAdmin')->getData();
            $empleado->setRoles($esAdmin ? ['ROLE_ADMIN'] : []);

            $em->persist($empleado);
            $em->flush();

            $this->addFlash('success', 'Empleado creado correctamente.');

            return $this->redirectToRoute('app_empleado_index');
        }

        return $this->render('empleado/new.html.twig', [
            'empleado' => $empleado,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/editar', name: 'app_empleado_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        User $empleado,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): Response {
        $form = $this->createForm(EmpleadoType::class, $empleado, [
            'es_edicion' => true,
            'roles_actuales' => $empleado->getRoles(),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $esAdmin = $form->get('esAdmin')->getData();

            if ($empleado === $this->getUser() && !$esAdmin) {
                $this->addFlash('error', 'No puedes quitarte el rol de administrador a ti mismo.');
            } else {
                $password = $form->get('plainPassword')->getData();
                if ($password) {
                    $empleado->setPassword($hasher->hashPassword($empleado, $password));
                }

                $empleado->setRoles($esAdmin ? ['ROLE_ADMIN'] : []);
                $em->flush();

                $this->addFlash('success', 'Empleado actualizado correctamente.');

                return $this->redirectToRoute('app_empleado_index');
            }
        }

        return $this->render('empleado/edit.html.twig', [
            'empleado' => $empleado,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/eliminar', name: 'app_empleado_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        User $empleado,
        EntityManagerInterface $em,
        RegistroJornadaRepository $registroRepository
    ): Response {
        if ($empleado === $this->getUser()) {
            $this->addFlash('error', 'No puedes eliminar tu propio usuario.');

            return $this->redirectToRoute('app_empleado_index');
        }

        $totalRegistros = $registroRepository->count(['empleado' => $empleado]);

        if ($totalRegistros > 0) {
            $this->addFlash(
                'error',
                'No se puede eliminar este empleado porque tiene ' . $totalRegistros . ' registros de jornada.'
            );

            return $this->redirectToRoute('app_empleado_index');
        }

        if ($this->isCsrfTokenValid('delete' . $empleado->getId(), $request->request->get('_token'))) {
            $em->remove($empleado);
            $em->flush();

            $this->addFlash('success', 'Empleado eliminado correctamente.');
        }

        return $this->redirectToRoute('app_empleado_index');
    }

    #[Route('/{id}/activo', name: 'app_empleado_toggle_activo', methods: ['POST'])]
    public function toggleActivo(
        Request $request,
        User $empleado,
        EntityManagerInterface $em
    ): Response {
        if ($empleado === $this->getUser()) {
            $this->addFlash('error', 'No puedes desactivar tu propio usuario.');

            return $this->redirectToRoute('app_empleado_index');
        }

        if ($this->isCsrfTokenValid('toggle' . $empleado->getId(), $request->request->get('_token'))) {
            $empleado->setActivo(!$empleado->isActivo());
            $em->flush();

            $this->addFlash(
                'success',
                $empleado->isActivo() ? 'Empleado activado.' : 'Empleado desactivado.'
            );
        }

        return $this->redirectToRoute('app_empleado_index');
    }
}
