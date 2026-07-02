<?php

namespace App\Controller\ERP;

use App\Entity\Marque;
use App\Form\MarqueType;
use App\Repository\MarqueRepository;
use App\Service\Marque\MarqueService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/erp/marques', name: 'erp_marque_')]
class MarqueController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(
        Request $request,
        MarqueRepository $repository,
        PaginatorInterface $paginator
    ): Response {

        $query = $repository->createQueryBuilder('m')
            ->orderBy('m.nom')
            ->getQuery();

        $marques = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            15
        );

        return $this->render('erp/marque/index.html.twig', [
            'marques' => $marques,
        ]);
    }

    #[Route('/nouveau', name: 'new')]
    public function new(
        Request $request,
        MarqueService $service
    ): Response {

        $marque = new Marque();

        $form = $this->createForm(MarqueType::class, $marque);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $service->save($marque);

            $this->addFlash(
                'success',
                'Marque enregistrée avec succès.'
            );

            return $this->redirectToRoute('erp_marque_index');
        }

        return $this->render('erp/marque/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'show')]
    public function show(Marque $marque): Response
    {
        return $this->render('erp/marque/show.html.twig', [
            'marque' => $marque,
        ]);
    }

    #[Route('/{id}/modifier', name: 'edit')]
    public function edit(
        Request $request,
        Marque $marque,
        MarqueService $service
    ): Response {

        $form = $this->createForm(MarqueType::class, $marque);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $service->save($marque);

            $this->addFlash(
                'success',
                'Marque modifiée.'
            );

            return $this->redirectToRoute('erp_marque_index');
        }

        return $this->render('erp/marque/edit.html.twig', [
            'form' => $form->createView(),
            'marque' => $marque,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Marque $marque,
        MarqueService $service
    ): Response {

        if ($this->isCsrfTokenValid(
            'delete'.$marque->getId(),
            $request->request->get('_token')
        )) {

            $service->delete($marque);

            $this->addFlash(
                'success',
                'Marque supprimée.'
            );
        }

        return $this->redirectToRoute('erp_marque_index');
    }
}
