<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Symfony\Listener\Request\Api;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Common\UI\Response\SimpleGenericResponse;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Bundle\SecurityBundle\Security\FirewallMap;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\Uid\Uuid;

#[AsEventListener(event: RequestEvent::class, method: 'onRequest')]
final class FailApiRequestWhenHeaderNotSet
{
    private ServiceStoreInterface $externalServiceStore;
    private FirewallMap $firewallMap;

    public function __construct(ServiceStoreInterface $externalServiceStore, FirewallMap $firewallMap)
    {
        $this->externalServiceStore = $externalServiceStore;
        $this->firewallMap = $firewallMap;
    }

    public function onRequest(RequestEvent $event): void
    {
        if (HttpKernelInterface::MAIN_REQUEST !== $event->getRequestType()) {
            return;
        }

        $request = $event->getRequest();

        $config = $this->firewallMap->getFirewallConfig($request);

        if (null === $config) {
            return;
        }

        if (Firewall::NAME_API !== $config->getName()) {
            return;
        }

        $excludedUrls = [
            '/api/doc',
            '/api/doc.json',
            '/api/health',
        ];

        if (in_array($request->getRequestUri(), $excludedUrls, true)) {
            return;
        }

        $serviceId = $request->headers->get('X-Sso-External-Service-Id');

        if (null === $serviceId) {
            $this->setFailResponse($event, Response::HTTP_BAD_REQUEST, 'No service ID provided in header.');

            return;
        }

        if (!Uuid::isValid($serviceId)) {
            $this->setFailResponse($event, Response::HTTP_BAD_REQUEST, 'Service ID in header is malformed.');

            return;
        }

        $service = $this->externalServiceStore->find(Uuid::fromString($serviceId));

        if (null !== $service) {
            return;
        }

        $this->setFailResponse($event, Response::HTTP_NOT_FOUND, 'Service with ID provided in header does not exist.');
    }

    private function setFailResponse(RequestEvent $event, int $code, string $details): void
    {
        $response = new SimpleGenericResponse($code, $details);
        $jsonResponse = new JsonResponse($response, $code);

        $event->setResponse($jsonResponse);
    }
}
