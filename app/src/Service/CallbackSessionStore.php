<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class CallbackSessionStore implements CallbackSessionStoreInterface
{
    public const CALLBACK_URL_SESSION_KEY = 'callback_url_session_key';

    private SessionInterface $session;

    public function __construct(RequestStack $requestStack)
    {
        $this->session = $requestStack->getSession();
    }

    public function initWithRequestData(Request $request): void
    {
        if (null !== $this->getCallbackHost()) {
            return;
        }

        $callbackUrl = $request->get('callback_host');

        if (!is_string($callbackUrl)) {
            return;
        }

        $this->session->set(self::CALLBACK_URL_SESSION_KEY, $callbackUrl);
    }

    public function getCallbackHost(): string|null
    {
        return $this->session->get(self::CALLBACK_URL_SESSION_KEY);
    }

    public function clear(): void
    {
        $this->session->remove(self::CALLBACK_URL_SESSION_KEY);
    }
}
