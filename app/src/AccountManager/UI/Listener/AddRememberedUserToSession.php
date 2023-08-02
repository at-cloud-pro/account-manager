<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Listener;

use App\AccountManager\UI\Cookie\RememberedUserStore\RememberedUserStoreInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent as SignInSuccessEvent;

#[AsEventListener(event: SignInSuccessEvent::class)]
final class AddRememberedUserToSession
{
    private readonly RememberedUserStoreInterface $rememberedUserStore;

    public function __construct(RememberedUserStoreInterface $rememberedUserStore)
    {
        $this->rememberedUserStore = $rememberedUserStore;
    }

    public function __invoke(SignInSuccessEvent $event): void
    {
        $request = $event->getRequest();
        $response = $event->getResponse();

        $loginFormData = $request->request->all();

        if (null === $response || !is_array($loginFormData['sign_in_form'])) {
            return;
        }

        $shouldUserBeRemembered = array_key_exists('shouldUserBeRemembered', $loginFormData['sign_in_form']);

        if (!$shouldUserBeRemembered) {
            return;
        }

        /** @var \App\AccountManager\Infrastructure\Doctrine\Entity\User\User $user */
        $user = $event->getUser();
        $modifiedResponse = $this->rememberedUserStore->rememberUserInResponse($user, $request, $response);

        $event->setResponse($modifiedResponse);
    }
}
