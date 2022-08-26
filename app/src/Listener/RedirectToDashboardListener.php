<?php

declare(strict_types=1);

namespace App\Listener;

use App\Service\CallbackSessionStoreInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class, method: 'onLoginSuccess')]
final class RedirectToDashboardListener
{
    private CallbackSessionStoreInterface $callbackSessionStore;
    private RouterInterface $router;

    public function __construct(
        CallbackSessionStoreInterface $callbackSessionStore,
        RouterInterface $router
    ) {
        $this->callbackSessionStore = $callbackSessionStore;
        $this->router = $router;
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        // prevent API login redirects
        if($event->getFirewallName() !== 'gui'){
            return;
        }
        
        $canonicalName = $this->callbackSessionStore->getServiceCanonicalName();

        if ('sso' === $canonicalName) {
            return;
        }

        $path = $this->router->generate('app_admin_account-list');
        $response = new RedirectResponse($path, Response::HTTP_FOUND);
        $event->setResponse($response);
    }
}
