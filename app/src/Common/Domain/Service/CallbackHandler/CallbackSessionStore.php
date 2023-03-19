<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\CallbackHandler;

use App\Common\Domain\Service\CallbackHandler\Exception\CallbackParamsNotFoundException;
use App\Common\Domain\Service\CallbackHandler\Exception\CallbackServiceNotRecognizedException;
use App\Common\Domain\Service\CallbackHandler\RedirectAction\CallbackActionInterface;
use App\Common\Domain\Service\CallbackHandler\RedirectAction\RedirectToExternalServiceCallbackAction;
use App\Common\Domain\Service\CallbackHandler\RedirectAction\StayInSsoCallbackAction;
use App\Common\Domain\Service\CallbackHandler\ServiceRequest\ServiceRequestResolver;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

final class CallbackSessionStore implements CallbackSessionStoreInterface
{
    private const SERVICE_NAME_SESSION_KEY = 'app.callback.name';
    private const ENVIRONMENT_NAME_SESSION_KEY = 'app.callback.environment';
    private const IS_SSO_SESSION_KEY = 'app.callback.is_sso_login';

    private const SSO_SERVICE_NAME = 'sso';

    private RequestStack $requestStack;
    private ExternalServiceRepository $serviceRepository;

    public function __construct(RequestStack $requestStack, ExternalServiceRepository $serviceRepository)
    {
        $this->requestStack = $requestStack;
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

        $session = $this->requestStack->getSession();

        if (self::SSO_SERVICE_NAME === $serviceNameFromRequest) {
            $this->clearSessionState();
            $session->set(self::IS_SSO_SESSION_KEY, true);

            return;
        }

        $serviceRequest = ServiceRequestResolver::fromString($serviceNameFromRequest);

        if (!$this->serviceRepository->exists($serviceRequest->serviceName, $serviceRequest->environmentName)) {
            throw new CallbackServiceNotRecognizedException();
        }

        $session->set(self::IS_SSO_SESSION_KEY, false);
        $session->set(self::SERVICE_NAME_SESSION_KEY, $serviceRequest->serviceName);
        $session->set(self::ENVIRONMENT_NAME_SESSION_KEY, $serviceRequest->environmentName);
    }

    public function getAction(): CallbackActionInterface
    {
        $session = $this->requestStack->getSession();

        if ($session->get(self::IS_SSO_SESSION_KEY, false)) {
            return new StayInSsoCallbackAction();
        }

        $serviceCanonicalName = $session->get(self::SERVICE_NAME_SESSION_KEY);
        $envName = $session->get(self::ENVIRONMENT_NAME_SESSION_KEY);

        $environmentAwareService = $this->serviceRepository->findOneByCanonicalNameAndEnvironmentName($serviceCanonicalName, $envName);

        if (!$environmentAwareService instanceof ExternalServiceEnvironment) {
            throw new \RuntimeException('You cannot log into this service no more.');
        }

        return new RedirectToExternalServiceCallbackAction(
            $environmentAwareService->getHost(),
            $environmentAwareService->getUrl()
        );
    }

    public function getService(): ExternalService|null
    {
        $session = $this->requestStack->getSession();

        if ($session->get(self::IS_SSO_SESSION_KEY, false)) {
            return null;
        }

        $serviceCanonicalName = $session->get(self::SERVICE_NAME_SESSION_KEY);

        return $this->serviceRepository->findOneBy(['canonicalName' => $serviceCanonicalName]);
    }

    public function clearSessionState(): void
    {
        $session = $this->requestStack->getSession();

        $session->remove(self::SERVICE_NAME_SESSION_KEY);
        $session->remove(self::ENVIRONMENT_NAME_SESSION_KEY);
        $session->remove(self::IS_SSO_SESSION_KEY);
    }

    private function isSessionConfigured(): bool
    {
        $session = $this->requestStack->getSession();

        $isSsoLogin = $session->get(self::IS_SSO_SESSION_KEY, false);
        $isExternalAppLogin = $session->has(self::SERVICE_NAME_SESSION_KEY);

        return $isSsoLogin || $isExternalAppLogin;
    }
}
