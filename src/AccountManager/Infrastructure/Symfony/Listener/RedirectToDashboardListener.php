<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Symfony\Listener;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\Common\Domain\Service\CallbackHandler\RedirectAction\StayInSsoCallbackAction;
use App\Common\Infrastructure\Symfony\Security\Firewall;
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

    public function __construct(CallbackSessionStoreInterface $callbackSessionStore, RouterInterface $router)
    {
        $this->callbackSessionStore = $callbackSessionStore;
        $this->router = $router;
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        if (!$this->supports($event)) {
            return;
        }

        $action = $this->callbackSessionStore->getAction();

        $path = $this->router->generate($action->getRedirectRoute());
        $response = new RedirectResponse($path, Response::HTTP_FOUND);

        $event->setResponse($response);
    }

    private function supports(LoginSuccessEvent $event): bool
    {
        if (Firewall::NAME_GUI !== $event->getFirewallName()) {
            return false;
        }

        /** @var User $user */
        $user = $event->getUser();

        if ($user->hasRole(UserRole::UserMustChangePassword)) {
            return false;
        }

        $action = $this->callbackSessionStore->getAction();

        if (!$action instanceof StayInSsoCallbackAction) {
            return false;
        }

        return true;
    }
}
