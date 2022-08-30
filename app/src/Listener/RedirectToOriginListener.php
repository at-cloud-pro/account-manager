<?php

declare(strict_types=1);

namespace App\Listener;

use App\Entity\User;
use App\Repository\ServiceRepositoryInterface;
use App\Service\Definition\CallbackSessionStoreInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class, method: 'onLoginSuccess')]
final class RedirectToOriginListener
{
    private CallbackSessionStoreInterface $callbackSessionStore;
    private ServiceRepositoryInterface $serviceRepository;
    private JWTTokenManagerInterface $tokenGenerator;

    public function __construct(
        CallbackSessionStoreInterface $callbackSessionStore,
        ServiceRepositoryInterface $serviceRepository,
        JWTTokenManagerInterface $tokenGenerator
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
        
        $envDescriptor = 'dev';
        $environment = $service->getEnvironmentByName($envDescriptor);

        $uri = $environment->getHost().$environment->getUrl();

        $user = $event->getUser();

        if (!$user instanceof User) {
            return;
        }

        $token = $this->tokenGenerator->create($user);

        $url = "{$uri}?token={$token}";

        $response = new RedirectResponse($url, Response::HTTP_FOUND);

        $event->setResponse($response);
    }
}
