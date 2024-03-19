<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Jwt;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTEncodedEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Events;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTManager;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\Security\Core\User\UserInterface;

#[AutoconfigureTag(name: 'lexik_jwt_authentication.jwt_manager')]
final class ProfileAwareJwtManager extends JWTManager implements ProfileAwareJwtManagerInterface
{
    public function createFromProfile(Profile $profile): string
    {
        $rolesAsArray = $profile->getRoles()->map(fn (ServiceRole $role) => $role->getApiValue()->value)->toArray();

        $payload = [
            'uit' => $profile->getIdentifierType(),
            'uiv' => $profile->getIdentifierValue(),
            'sr' => $rolesAsArray,
            'email' => $profile->getUser()->getEmail()->toString(),
        ];

        return $this->generateJwtStringAndDispatchEvents($profile->getUser(), $payload);
    }

    /** @param mixed[] $payload */
    private function generateJwtStringAndDispatchEvents(UserInterface $user, array $payload): string
    {
        $jwtCreatedEvent = new JWTCreatedEvent($payload, $user);
        $this->dispatcher->dispatch($jwtCreatedEvent, Events::JWT_CREATED);

        $jwtString = $this->jwtEncoder->encode($jwtCreatedEvent->getData());
        $jwtEncodedEvent = new JWTEncodedEvent($jwtString);

        $this->dispatcher->dispatch($jwtEncodedEvent, Events::JWT_ENCODED);

        return $jwtString;
    }
}
