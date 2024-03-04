<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Symfony\Listener\RedirectOnLogin;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Infrastructure\Symfony\Security\Firewall;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\Routing\RouterInterface;

#[AsEventListener(event: RequestEvent::class, method: 'onRequest')]
final class RedirectToConfirmEmailListener
{
    private RouterInterface $router;
    private Security $security;

    private const array ALLOWED_URLS_WITHOUT_EMAIL_BEING_CONFIRMED = [
        'app.landing',
        'app.authorization.sign-in-form',
        'app.generic_error_page',
        'app.sign_out',
        'app.changelog',
        'app.account.confirm-email',
        'app.account.resend-confirmation-email',
    ];

    public function __construct(RouterInterface $router, Security $security)
    {
        $this->router = $router;
        $this->security = $security;
    }

    public function onRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $currentUser = $this->security->getUser();

        if (!$currentUser instanceof User) {
            return;
        }

        $request = $event->getRequest();
        $route = $request->attributes->get('_route');

        /** @var Security\FirewallConfig $firewall */
        $firewall = $this->security->getFirewallConfig($request);
        $firewallName = $firewall->getName();

        if (Firewall::NAME_GUI !== $firewallName) {
            return;
        }

        if ($currentUser->isEmailConfirmed()) {
            return;
        }

        if (in_array($route, self::ALLOWED_URLS_WITHOUT_EMAIL_BEING_CONFIRMED, true)) {
            return;
        }

        $url = $this->router->generate('app.account.confirm-email');
        $response = new RedirectResponse($url);
        $event->setResponse($response);
    }
}
