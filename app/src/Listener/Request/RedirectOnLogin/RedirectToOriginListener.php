<?php

declare(strict_types=1);

namespace App\Listener\Request\RedirectOnLogin;

use App\Entity\User;
use App\Security\Firewall;
use App\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\Service\CallbackHandler\RedirectAction\RedirectToExternalServiceCallbackAction;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class, method: 'onLoginSuccess')]
final class RedirectToOriginListener
{
    private CallbackSessionStoreInterface $callbackSessionStore;
    private JWTTokenManagerInterface $tokenGenerator;

    public function __construct(
        CallbackSessionStoreInterface $callbackSessionStore,
        JWTTokenManagerInterface $tokenGenerator
    ) {
        $this->callbackSessionStore = $callbackSessionStore;
        $this->tokenGenerator = $tokenGenerator;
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

        $this->callbackSessionStore->clearSessionState();
        $redirectUrl = $action->getRedirectRoute();
        $token = $this->tokenGenerator->create($user);

        $url = "{$redirectUrl}?token={$token}";
        $response = new RedirectResponse($url, Response::HTTP_FOUND);

        $event->setResponse($response);
    }
}
