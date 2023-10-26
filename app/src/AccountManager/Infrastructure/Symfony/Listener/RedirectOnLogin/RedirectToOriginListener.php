<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Symfony\Listener\RedirectOnLogin;

use App\AccountManager\Domain\Service\ServiceAuthenticator\ServiceAuthenticatorInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\Common\Domain\Service\CallbackHandler\RedirectAction\RedirectToExternalServiceCallbackAction;
use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class)]
final class RedirectToOriginListener
{
    private CallbackSessionStoreInterface $callbackSessionStore;
    private RouterInterface $router;
    private ServiceAuthenticatorInterface $serviceAuthenticator;

    public function __construct(CallbackSessionStoreInterface $callbackSessionStore, RouterInterface $router, ServiceAuthenticatorInterface $serviceAuthenticator)
    {
        $this->callbackSessionStore = $callbackSessionStore;
        $this->router = $router;
        $this->serviceAuthenticator = $serviceAuthenticator;
    }

    public function __invoke(LoginSuccessEvent $event): void
    {
        if ($this->isApiLogin($event)) {
            return;
        }

        /** @var User $user */
        $user = $event->getUser();

        $action = $this->callbackSessionStore->getAction();

        if (!$action instanceof RedirectToExternalServiceCallbackAction) {
            return;
        }

        /** @var Service $service */
        $service = $this->callbackSessionStore->getService();

        if (!$this->serviceAuthenticator->isUserAllowedToSignIn($user, $service)) {
            $url = $this->router->generate('app.generic_error_page', ['errorKey' => 'not-authorized']);
            $response = new RedirectResponse($url);
            $event->setResponse($response);

            return;
        }

        $url = $this->router->generate('app.callback.redirect_to_external_service');
        $response = new RedirectResponse($url);
        $event->setResponse($response);
    }

    private function isApiLogin(LoginSuccessEvent $event): bool
    {
        return Firewall::NAME_API === $event->getFirewallName();
    }
}
