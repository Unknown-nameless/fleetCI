<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\JsonResponse;

abstract class BaseController extends AbstractController
{
    /**
     * Message de succès
     */
    protected function success(
        string $message
    ): void
    {
        $this->addFlash('success', $message);
    }

    /**
     * Message d'erreur
     */
    protected function error(
        string $message
    ): void
    {
        $this->addFlash('danger', $message);
    }

    /**
     * Message d'information
     */
    protected function info(
        string $message
    ): void
    {
        $this->addFlash('info', $message);
    }

    /**
     * Redirection simplifiée
     */
    protected function back(
        string $route
    ): RedirectResponse
    {
        return $this->redirectToRoute($route);
    }

    /**
     * Réponse JSON standardisée
     */
    protected function jsonSuccess(
        mixed $data = null,
        string $message = 'Succès'
    ): JsonResponse
    {
        return $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    protected function jsonError(
        string $message = 'Erreur'
    ): JsonResponse
    {
        return $this->json([
            'success' => false,
            'message' => $message
        ]);
    }
}
