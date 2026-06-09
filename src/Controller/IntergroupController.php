<?php

namespace App\Controller;

use App\Entity\Intergroup;
use App\Form\IntergroupType;
use App\Repository\IntergroupRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/intergroup')]
class IntergroupController extends AbstractController
{
    #[Route('/', name: 'app_intergroup_index', methods: ['GET'])]
    public function index(IntergroupRepository $intergroupRepository): Response
    {
        return $this->render('intergroup/index.html.twig', [
            'intergroups' => $intergroupRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_intergroup_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $intergroup = new Intergroup();
        $form = $this->createForm(IntergroupType::class, $intergroup);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($intergroup);
            $entityManager->flush();

            return $this->redirectToRoute('app_intergroup_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('intergroup/new.html.twig', [
            'intergroup' => $intergroup,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_intergroup_show', methods: ['GET'])]
    public function show(Intergroup $intergroup): Response
    {
        return $this->render('intergroup/show.html.twig', [
            'intergroup' => $intergroup,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_intergroup_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Intergroup $intergroup, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(IntergroupType::class, $intergroup);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_intergroup_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('intergroup/edit.html.twig', [
            'intergroup' => $intergroup,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_intergroup_delete', methods: ['POST'])]
    public function delete(Request $request, Intergroup $intergroup, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$intergroup->getId(), $request->request->get('_token'))) {
            $entityManager->remove($intergroup);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_intergroup_index', [], Response::HTTP_SEE_OTHER);
    }
}
