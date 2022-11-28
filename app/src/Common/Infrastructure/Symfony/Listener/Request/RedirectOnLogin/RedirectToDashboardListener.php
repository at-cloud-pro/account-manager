<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Symfony\Listener\Request\RedirectOnLogin;

use App\Common\Domain\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\Common\Domain\Service\CallbackHandler\RedirectAction\StayInSsoCallbackAction;
use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class, method: 'onLoginSuccess')]
final class RedirectToDashboardListener
{
    private CallbackSessionStoreInterface $callbackSessionStore;
    private RouterInterface $router;
    private Security $security;

    public function __construct(
        CallbackSessionStoreInterface $callbackSessionStore,
        RouterInterface $router,
        Security $security
    ) {
        $this->callbackSessionStore = $callbackSessionStore;
        $this->router = $router;
        $this->security = $security;
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        // prevent API login redirects
        if (Firewall::NAME_GUI !== $event->getFirewallName()) {
            return;
        }

        $action = $this->callbackSessionStore->getAction();

        if (!$action instanceof StayInSsoCallbackAction) {
            return;
        }

        $path = $this->router->generate($action->getRedirectRoute());

        // if user has not verified their email, redirect them to do this
        if (!$this->security->isGranted(UserRole::ROLE_EMAIL_VERIFIED)) {
            $path = $this->router->generate('app.dashboard.verify_email');
        }

        $response = new RedirectResponse($path, Response::HTTP_FOUND);
        $event->setResponse($response);
    }
}
