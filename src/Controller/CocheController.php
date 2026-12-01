<?php

namespace App\Controller;

use App\Entity\Coche;
use App\Form\CocheType;
use App\Repository\CocheRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/coche')]
final class CocheController extends AbstractController
{
    #[Route('', name: 'app_coche_index', methods: ['GET'])]
    public function index(CocheRepository $cocheRepository): Response
    {
        if ($this->isGranted('ROLE_TRABAJADOR')) {
            $coches = $cocheRepository->findAll();
        } else {
            $coches = $cocheRepository->findBy([
                'disponible' => true
            ]);
        }

        return $this->render('coche/index.html.twig', [
            'coches' => $coches,
        ]);
    }

    #[Route('/new', name: 'app_coche_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $coche = new Coche();
        $form = $this->createForm(CocheType::class, $coche);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($coche);
            $entityManager->flush();

            return $this->redirectToRoute('app_coche_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('coche/new.html.twig', [
            'coche' => $coche,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_coche_show', methods: ['GET'])]
    public function show(Coche $coche): Response
    {
        return $this->render('coche/show.html.twig', [
            'coche' => $coche,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_coche_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Coche $coche, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CocheType::class, $coche);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_coche_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('coche/edit.html.twig', [
            'coche' => $coche,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_coche_delete', methods: ['POST'])]
    public function delete(Request $request, Coche $coche, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$coche->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($coche);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_coche_index', [], Response::HTTP_SEE_OTHER);
    }
}
