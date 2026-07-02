<?php

namespace App\Controller\Vehicule;

use App\Controller\BaseController;
use App\Entity\Vehicule;
use App\Form\VehiculeType;
use App\Repository\VehiculeRepository;
use App\Service\Vehicule\VehiculeStatisticsService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/vehicules')]
class VehiculeController extends BaseController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly VehiculeRepository $repository,
        private readonly VehiculeStatisticsService $statisticsService,
    ) {
    }

    #[Route('/', name: 'app_vehicule_index')]
    public function index(): Response
    {
        return $this->render('vehicule/index.html.twig', [
            'vehicules' => $this->repository->findBy([], [
                'immatriculation' => 'ASC'
            ]),
            'stats' => $this->statisticsService->dashboard(),
        ]);
    }

    #[Route('/new', name: 'app_vehicule_new')]
    public function new(Request $request): Response
    {
        $vehicule = new Vehicule();

        $form = $this->createForm(VehiculeType::class, $vehicule);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $this->em->persist($vehicule);

            $this->em->flush();

            $this->success('Véhicule enregistré avec succès.');

            return $this->redirectToRoute('app_vehicule_index');
        }

        return $this->render('vehicule/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_vehicule_show')]
    public function show(Vehicule $vehicule): Response
    {
        return $this->render('vehicule/show.html.twig', [
            'vehicule' => $vehicule,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_vehicule_edit')]
    public function edit(
        Request $request,
        Vehicule $vehicule
    ): Response {

        $form = $this->createForm(VehiculeType::class, $vehicule);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $this->em->flush();

            $this->success('Véhicule modifié avec succès.');

            return $this->redirectToRoute('app_vehicule_index');
        }

        return $this->render('vehicule/edit.html.twig', [
            'form' => $form,
            'vehicule' => $vehicule,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_vehicule_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Vehicule $vehicule
    ): Response {

        if ($this->isCsrfTokenValid(
            'delete'.$vehicule->getId(),
            $request->request->get('_token')
        )) {

            $this->em->remove($vehicule);

            $this->em->flush();

            $this->success('Véhicule supprimé.');

        }

        return $this->redirectToRoute('app_vehicule_index');
    }
}
