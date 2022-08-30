<?php

declare(strict_types=1);

namespace App\Service\Callback;

use App\Repository\ServiceRepositoryInterface;
use App\Service\Callback\EnvironmentAwareService\EnvironmentAwareService;
use App\Service\Callback\EnvironmentAwareService\EnvironmentAwareServiceInterface;
use App\Service\Callback\Exception\CallbackParamsNotFoundException;
use App\Service\Callback\Exception\CallbackServiceNotRecognizedException;
use App\Service\Callback\RedirectAction\CallbackActionInterface;
use App\Service\Callback\RedirectAction\RedirectToExternalServiceCallbackAction;
use App\Service\Callback\RedirectAction\StayInSsoCallbackAction;
use App\Service\Callback\ServiceRequest\ServiceRequestResolver;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class CallbackSessionStore implements CallbackSessionStoreInterface
{
    private const SERVICE_NAME_SESSION_KEY = 'app.callback.name';
    private const ENVIRONMENT_NAME_SESSION_KEY = 'app.callback.environment';
    private const IS_SSO_SESSION_KEY = 'app.callback.is_sso_login';

    private const SSO_SERVICE_NAME = 'sso';

    private SessionInterface $session;
    private ServiceRepositoryInterface $serviceRepository;

    public function __construct(RequestStack $requestStack, ServiceRepositoryInterface $serviceRepository)
    {
        $this->session = $requestStack->getSession();
        $this->serviceRepository = $serviceRepository;
    }

    /**
     * @throws CallbackServiceNotRecognizedException thrown when request contains service name which is not registered
     * @throws CallbackParamsNotFoundException       thrown when session is not initialized and param is not given in request
     */
    public function initWithRequestData(Request $request): void
    {
        $serviceNameFromRequest = $request->get('service');

        $isSessionConfigured = $this->isSessionConfigured();

        $isServiceNameInRequestGiven = is_string($serviceNameFromRequest);

        if (!$isSessionConfigured && !$isServiceNameInRequestGiven) {
            throw new CallbackParamsNotFoundException();
        }

        if ($isSessionConfigured && !$isServiceNameInRequestGiven) {
            return;
        }

        if (self::SSO_SERVICE_NAME === $serviceNameFromRequest) {
            $this->clearSessionState();
            $this->session->set(self::IS_SSO_SESSION_KEY, true);

            return;
        }

        $serviceRequest = ServiceRequestResolver::fromString($serviceNameFromRequest);

        if (!$this->serviceRepository->exists($serviceRequest->serviceName, $serviceRequest->environmentName)) {
            throw new CallbackServiceNotRecognizedException();
        }

        $this->session->set(self::IS_SSO_SESSION_KEY, false);
        $this->session->set(self::SERVICE_NAME_SESSION_KEY, $serviceRequest->serviceName);
        $this->session->set(self::ENVIRONMENT_NAME_SESSION_KEY, $serviceRequest->environmentName);
    }

    public function getAction(): CallbackActionInterface
    {
        if ($this->session->get(self::IS_SSO_SESSION_KEY, false)) {
            return new StayInSsoCallbackAction();
        }

        $serviceCanonicalName = $this->session->get(self::SERVICE_NAME_SESSION_KEY);
        $envName = $this->session->get(self::ENVIRONMENT_NAME_SESSION_KEY);

        $environmentAwareService = $this->serviceRepository->findOneByCanonicalNameAndEnvironmentName($serviceCanonicalName, $envName);

        if (!$environmentAwareService instanceof EnvironmentAwareServiceInterface) {
            throw new \RuntimeException('You cannot log into this service no more.');
        }

        return new RedirectToExternalServiceCallbackAction($environmentAwareService);
    }

    public function clearSessionState(): void
    {
        $this->session->remove(self::SERVICE_NAME_SESSION_KEY);
        $this->session->remove(self::ENVIRONMENT_NAME_SESSION_KEY);
        $this->session->remove(self::IS_SSO_SESSION_KEY);
    }

    private function isSessionConfigured(): bool
    {
        $isSsoLogin = $this->session->get(self::IS_SSO_SESSION_KEY, false);
        $isExternalAppLogin = $this->session->has(self::SERVICE_NAME_SESSION_KEY);

        return $isSsoLogin || $isExternalAppLogin;
    }
}
