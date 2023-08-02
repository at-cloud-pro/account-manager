<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Symfony\Listener\RedirectOnLogin;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\Common\Domain\Service\CallbackHandler\RedirectAction\RedirectToExternalServiceCallbackAction;
use App\Common\Infrastructure\Symfony\Security\Firewall;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class, method: 'onLoginSuccess')]
final class RedirectToOriginListener
{
    private CallbackSessionStoreInterface $callbackSessionStore;
    private RouterInterface $router;

    public function __construct(CallbackSessionStoreInterface $callbackSessionStore, RouterInterface $router)
    {
        $this->callbackSessionStore = $callbackSessionStore;
        $this->router = $router;
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        // prevent API login redirects
        if (Firewall::NAME_GUI !== $event->getFirewallName()) {
            return;
        }

        $user = $event->getUser();

        if (!$user instanceof User) {
            return;
        }

        $action = $this->callbackSessionStore->getAction();

        if (!$action instanceof RedirectToExternalServiceCallbackAction) {
            return;
        }

        $url = $this->router->generate('app.callback.redirect_to_external_service');
        $response = new RedirectResponse($url);
        $event->setResponse($response);
    }
}
