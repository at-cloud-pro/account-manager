<?php

declare(strict_types=1);

namespace App\Listener;

use App\Entity\User;
use App\Repository\ServiceRepositoryInterface;
use App\Service\Definition\CallbackSessionStoreInterface;
use App\Service\TokenGeneratorInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class, method: 'onLoginSuccess')]
final class RedirectToOriginListener
{
    private CallbackSessionStoreInterface $callbackSessionStore;
    private ServiceRepositoryInterface $serviceRepository;
    private TokenGeneratorInterface $tokenGenerator;

    public function __construct(
        CallbackSessionStoreInterface $callbackSessionStore,
        ServiceRepositoryInterface $serviceRepository,
        TokenGeneratorInterface $tokenGenerator
    ) {
        $this->callbackSessionStore = $callbackSessionStore;
        $this->serviceRepository = $serviceRepository;
        $this->tokenGenerator = $tokenGenerator;
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        // prevent API login redirects
        if ('gui' !== $event->getFirewallName()) {
            return;
        }

        $canonicalName = $this->callbackSessionStore->getServiceCanonicalName();

        // this will never happen, we're checking if name is recognized before
        if (null === $canonicalName || 'sso' === $canonicalName) {
            return;
        }

        $this->callbackSessionStore->clear();

        $service = $this->serviceRepository->findOneByCanonicalName($canonicalName);

        // this will never happen, we're checking if service is recognized before
        if (null === $service) {
            return;
        }

        $uri = $service->getHost().$service->getUrl();

        $user = $event->getUser();

        if (!$user instanceof User) {
            return;
        }

        $token = $this->tokenGenerator->generateTokenForUser($user);

        $url = "{$uri}?token={$token}";

        $response = new RedirectResponse($url, Response::HTTP_FOUND);

        $event->setResponse($response);
    }
}
