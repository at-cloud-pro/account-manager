<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\CallbackHostNotRecognizedException;
use App\Repository\ServiceRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class CallbackSessionStore implements CallbackSessionStoreInterface
{
    public const CALLBACK_URL_SESSION_KEY = 'callback_url_session_key';

    private SessionInterface $session;
    private ServiceRepository $serviceRepository;

    public function __construct(RequestStack $requestStack, ServiceRepository $serviceRepository)
    {
        $this->session = $requestStack->getSession();
        $this->serviceRepository = $serviceRepository;
    }

    /** @throws CallbackHostNotRecognizedException thrown when request contains callback host which is not registered */
    public function initWithRequestData(Request $request): void
    {
        $hostAlreadyExist = is_string($this->getCallbackHost());
        if ($hostAlreadyExist) {
            return;
        }

        $callbackHost = $request->get('callback_host');

        $hostIsNotGivenInRequest = !is_string($callbackHost);
        if ($hostIsNotGivenInRequest) {
            return;
        }

        if (!$this->serviceRepository->checkCallbackHostIsRegistered($callbackHost)) {
            throw CallbackHostNotRecognizedException::withHost($callbackHost);
        }

        $this->session->set(self::CALLBACK_URL_SESSION_KEY, $callbackHost);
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
