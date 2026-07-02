<?php

namespace App\Service\Base;

use Psr\Log\LoggerInterface;
use Symfony\Bundle\SecurityBundle\Security;

abstract class BaseService
{
    public function __construct(
        protected readonly Security $security,
        protected readonly LoggerInterface $logger,
    ) {
    }

    /**
     * Retourne l'utilisateur connecté.
     */
    protected function getUser()
    {
        return $this->security->getUser();
    }

    /**
     * Retourne la date actuelle.
     */
    protected function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable();
    }

    /**
     * Journalise une information.
     */
    protected function logInfo(string $message, array $context = []): void
    {
        $this->logger->info($message, $context);
    }

    /**
     * Journalise une erreur.
     */
    protected function logError(string $message, array $context = []): void
    {
        $this->logger->error($message, $context);
    }
}
