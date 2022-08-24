<?php

declare(strict_types=1);

namespace App\Listener;

use App\Service\CallbackSessionStoreInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

#[AsEventListener(event: LoginSuccessEvent::class, method: 'onLoginSuccess')]
final class RedirectToOriginListener
{
    private CallbackSessionStoreInterface $callbackSessionStore;

    public function __construct(CallbackSessionStoreInterface $callbackSessionStore)
    {
        $this->callbackSessionStore = $callbackSessionStore;
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $host = $this->callbackSessionStore->getCallbackHost();
        $this->callbackSessionStore->clear();

        $url = "{$host}?user_email={$event->getUser()->getUserIdentifier()}";

        $response = new RedirectResponse($url, Response::HTTP_MOVED_PERMANENTLY);
        
        $event->setResponse($response);
    }
}
