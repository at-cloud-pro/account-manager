<?php

declare(strict_types=1);

namespace App\User\Application\Listener;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\ExternalService\Application\Event\ServiceWasCreatedEvent;
use App\User\Application\Event\UserPasswordWasChangedEvent;
use App\User\Domain\Store\UserStoreInterface;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

#[AsEventListener(event: ServiceWasCreatedEvent::class, method: '__invoke')]
final class UserCreateServiceListener
{
    private UserStoreInterface $userStore;
    private Security $security;
    private TokenStorageInterface $tokenStorage;

    public function __construct(UserStoreInterface $userStore, Security $security, TokenStorageInterface $tokenStorage)
    {
        $this->userStore = $userStore;
        $this->security = $security;
        $this->tokenStorage = $tokenStorage;
    }

    public function __invoke(ServiceWasCreatedEvent $event): void
    {
        /** @var User $currentUser */
        $currentUser = $this->security->getUser();

        if(!$currentUser->hasRole(UserRole::ServiceCreator)){
            return;
        }

        $currentUser->removeRole(UserRole::ServiceCreator);
        $this->userStore->store($currentUser);

        // prevent user being logged out
        $token = new UsernamePasswordToken(
            $currentUser,
            Firewall::NAME_GUI,
            $currentUser->getRoles()
        );
        $this->tokenStorage->setToken($token);
    }
}
