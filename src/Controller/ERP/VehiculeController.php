<?php

namespace App\Controller\ERP;

use App\Entity\Vehicule;
use App\Form\VehiculeType;
use App\Repository\VehiculeRepository;
use App\Service\Vehicule\VehiculeService;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\MarqueRepository;
use App\Enum\VehiculeStatut;

#[Route('/erp/vehicules', name: 'erp_vehicule_')]
class VehiculeController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(
        Request $request,
        VehiculeRepository $repository,
        MarqueRepository $marqueRepository,
        PaginatorInterface $paginator
    ): Response {

        $q = $request->query->get('q');

        $marque = null;

        if ($request->query->get('marque')) {
            $marque = $marqueRepository->find(
                $request->query->get('marque')
            );
        }

        $statut = null;

        if ($request->query->get('statut')) {
            $statut = VehiculeStatut::from(
                $request->query->get('statut')
            );
        }

        $query = $repository->search(
            $q,
            $marque,
            $statut
        );

        $vehicules = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            15
        );

        return $this->render(
            'erp/vehicule/index.html.twig',
            [
                'vehicules' => $vehicules,
                'marques' => $marqueRepository->findBy([], ['nom' => 'ASC']),
                'statuts' => VehiculeStatut::cases(),
                'q' => $q,
                'statutSelectionne' => $statut?->value,
                'marqueSelectionnee' => $marque?->getId(),
            ]
        );
    }

    #[Route('/nouveau', name: 'new')]
    public function new(
        Request $request,
        VehiculeService $vehiculeService
    ): Response {

        $vehicule = new Vehicule();

        $form = $this->createForm(VehiculeType::class, $vehicule);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $vehiculeService->save($vehicule);

            $this->addFlash(
                'success',
                'Le véhicule a été enregistré avec succès.'
            );

            return $this->redirectToRoute('erp_vehicule_index');
        }

        return $this->render('erp/vehicule/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'show')]
    public function show(Vehicule $vehicule): Response
    {
        return $this->render('erp/vehicule/show.html.twig', [
            'vehicule' => $vehicule,
        ]);
    }

    #[Route('/{id}/modifier', name: 'edit')]
    public function edit(
        Request $request,
        Vehicule $vehicule,
        VehiculeService $vehiculeService
    ): Response {

        $form = $this->createForm(
            VehiculeType::class,
            $vehicule
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $vehiculeService->save($vehicule);

            $this->addFlash(
                'success',
                'Le véhicule a été modifié.'
            );

            return $this->redirectToRoute('erp_vehicule_index');
        }

        return $this->render('erp/vehicule/edit.html.twig', [
            'form' => $form->createView(),
            'vehicule' => $vehicule,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Vehicule $vehicule,
        VehiculeService $vehiculeService
    ): Response {

        if (
            $this->isCsrfTokenValid(
                'delete'.$vehicule->getId(),
                $request->request->get('_token')
            )
        ) {

            $vehiculeService->delete($vehicule);

            $this->addFlash(
                'success',
                'Le véhicule a été supprimé.'
            );
        }

        return $this->redirectToRoute('erp_vehicule_index');
    }
}
