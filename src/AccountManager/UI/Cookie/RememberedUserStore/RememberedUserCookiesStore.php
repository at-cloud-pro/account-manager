<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Cookie\RememberedUserStore;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\UI\Cookie\CookieKey;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

final class RememberedUserCookiesStore implements RememberedUserStoreInterface
{
    private readonly SerializerInterface $serializer;

    public function __construct(SerializerInterface $serializer)
    {
        $this->serializer = $serializer;
    }

    public function rememberUserInResponse(User $user, Request $request, Response $response): Response
    {
        $rememberedUsers = $this->getRememberedUsersFromRequest($request);

        $usersWithSameEmail = array_filter($rememberedUsers, fn (RememberedUserCookieFlyweight $cookieUser) => $cookieUser->email === $user->getEmail()->toString());

        if (0 !== count($usersWithSameEmail)) {
            return $response;
        }

        $rememberedUsers[] = new RememberedUserCookieFlyweight($user->getName(), $user->getEmail()->toString());

        $json = $this->serializer->serialize($rememberedUsers, 'json');

        $cookie = new Cookie(CookieKey::REMEMBERED_USERS, $json);
        $response->headers->setCookie($cookie);

        return $response;
    }

    public function getRememberedUsersFromRequest(Request $request): array
    {
        $currentlyRememberedUsersJson = $request->cookies->get(CookieKey::REMEMBERED_USERS, '[]');

        $type = RememberedUserCookieFlyweight::class.'[]';

        return $this->serializer->deserialize($currentlyRememberedUsersJson, $type, 'json');
    }
}
