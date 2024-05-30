<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Symfony\Listener;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Infrastructure\Symfony\Security\Firewall;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class)]
final readonly class ForcePasswordChangeListener
{
    public function __construct(private UrlGeneratorInterface $urlGenerator) {}

    public function __invoke(LoginSuccessEvent $event): void
    {
        if (!$this->supports($event)) {
            return;
        }

        $path = $this->urlGenerator->generate('app.account.forced-password-change', []);

        $response = new RedirectResponse($path);
        $event->setResponse($response);
    }

    private function supports(LoginSuccessEvent $event): bool
    {
        if (Firewall::NAME_GUI !== $event->getFirewallName()) {
            return false;
        }

        /** @var User $user */
        $user = $event->getUser();

        return $user->hasRole(UserRole::UserMustChangePassword);
    }
}
