<?php

declare(strict_types=1);

namespace App\Listener;

use App\Repository\ServiceRepositoryInterface;
use App\Service\CallbackSessionStoreInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class, method: 'onLoginSuccess')]
final class RedirectToOriginListener
{
    private CallbackSessionStoreInterface $callbackSessionStore;
    private ServiceRepositoryInterface $serviceRepository;

    public function __construct(CallbackSessionStoreInterface $callbackSessionStore, ServiceRepositoryInterface $serviceRepository)
    {
        $this->callbackSessionStore = $callbackSessionStore;
        $this->serviceRepository = $serviceRepository;
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $canonicalName = $this->callbackSessionStore->getServiceCanonicalName();

        // this will never happen, we're checking if name is recognized before
        if (null === $canonicalName) {
            return;
        }

        $this->callbackSessionStore->clear();

        $service = $this->serviceRepository->findOneByCanonicalName($canonicalName);

        // this will never happen, we're checking if service is recognized before
        if (null === $service) {
            return;
        }

        $uri = $service->getHost().$service->getUrl();

        //todo: token generation
        $token = $event->getUser()->getUserIdentifier();
        
        $encodedToken = urlencode($token);

        $url = "$uri?token=$encodedToken";

        $response = new RedirectResponse($url, Response::HTTP_FOUND);

        $event->setResponse($response);
    }
}
