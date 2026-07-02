<?php

namespace App\Controller\ERP;

use App\Entity\Modele;
use App\Form\ModeleType;
use App\Repository\ModeleRepository;
use App\Service\Modele\ModeleService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/erp/modeles', name: 'erp_modele_')]
class ModeleController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(
        Request $request,
        ModeleRepository $repository,
        PaginatorInterface $paginator
    ): Response {

        $query = $repository->createQueryBuilder('m')
            ->leftJoin('m.marque', 'marque')
            ->addSelect('marque')
            ->orderBy('marque.nom')
            ->addOrderBy('m.nom')
            ->getQuery();

        $modeles = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            20
        );

        return $this->render('erp/modele/index.html.twig', [
            'modeles' => $modeles,
        ]);
    }

    #[Route('/nouveau', name: 'new')]
    public function new(
        Request $request,
        ModeleService $service
    ): Response {

        $modele = new Modele();

        $form = $this->createForm(ModeleType::class, $modele);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $service->save($modele);

            $this->addFlash(
                'success',
                'Le modèle a été créé avec succès.'
            );

            return $this->redirectToRoute('erp_modele_index');
        }

        return $this->render('erp/modele/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'show')]
    public function show(Modele $modele): Response
    {
        return $this->render('erp/modele/show.html.twig', [
            'modele' => $modele,
        ]);
    }

    #[Route('/{id}/modifier', name: 'edit')]
    public function edit(
        Request $request,
        Modele $modele,
        ModeleService $service
    ): Response {

        $form = $this->createForm(ModeleType::class, $modele);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $service->save($modele);

            $this->addFlash(
                'success',
                'Le modèle a été modifié.'
            );

            return $this->redirectToRoute('erp_modele_index');
        }

        return $this->render('erp/modele/edit.html.twig', [
            'form' => $form->createView(),
            'modele' => $modele,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Modele $modele,
        ModeleService $service
    ): Response {

        if ($this->isCsrfTokenValid(
            'delete'.$modele->getId(),
            $request->request->get('_token')
        )) {

            $service->delete($modele);

            $this->addFlash(
                'success',
                'Le modèle a été supprimé.'
            );
        }

        return $this->redirectToRoute('erp_modele_index');
    }
}
