<?php

declare(strict_types=1);

namespace App\Service\Impl;

use App\Exception\ServiceRecognizedException;
use App\Repository\ServiceRepositoryInterface;
use App\Service\Definition\CallbackSessionStoreInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class CallbackSessionStore implements CallbackSessionStoreInterface
{
    public const SERVICE_CANONICAL_NAME_SESSION_KEY = 'service_canonical_name_session_key';

    private SessionInterface $session;
    private ServiceRepositoryInterface $serviceRepository;

    public function __construct(RequestStack $requestStack, ServiceRepositoryInterface $serviceRepository)
    {
        $this->session = $requestStack->getSession();
        $this->serviceRepository = $serviceRepository;
    }

    /** @throws ServiceRecognizedException thrown when request contains service name which is not registered */
    public function initWithRequestData(Request $request): void
    {
        $serviceNameAlreadySet = is_string($this->getServiceCanonicalName());
        if ($serviceNameAlreadySet) {
            return;
        }

        $serviceCanonicalName = $request->get('service');

        $serviceNameIsNotGivenInRequest = !is_string($serviceCanonicalName);
        if ($serviceNameIsNotGivenInRequest) {
            return;
        }

        if (!$this->serviceRepository->checkServiceExistsByCanonicalName($serviceCanonicalName)) {
            throw ServiceRecognizedException::withCannonicalName($serviceCanonicalName);
        }

        $this->session->set(self::SERVICE_CANONICAL_NAME_SESSION_KEY, $serviceCanonicalName);
    }

    public function getServiceCanonicalName(): string|null
    {
        return $this->session->get(self::SERVICE_CANONICAL_NAME_SESSION_KEY);
    }

    public function clear(): void
    {
        $this->session->remove(self::SERVICE_CANONICAL_NAME_SESSION_KEY);
    }
}
