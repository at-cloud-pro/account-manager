<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Symfony\Listener\Request\Api;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Common\UI\Response\SimpleGenericResponse;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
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
    private ExternalServiceRepository $externalServiceRepository;
    private FirewallMap $firewallMap;

    public function __construct(ExternalServiceRepository $externalServiceRepository, FirewallMap $firewallMap)
    {
        $this->externalServiceRepository = $externalServiceRepository;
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

        if (in_array($request->getRequestUri(), $excludedUrls)) {
            return;
        }

        $externalServiceId = $request->headers->get('X-Sso-External-Service-Id');

        if (null === $externalServiceId) {
            $this->setFailResponse($event, 'No service ID provided in header.');

            return;
        }

        if (!Uuid::isValid($externalServiceId)) {
            $this->setFailResponse($event, 'Service ID in header is malformed.');

            return;
        }

        $service = $this->externalServiceRepository->find(Uuid::fromString($externalServiceId));

        if (null !== $service) {
            return;
        }

        $this->setFailResponse($event, 'Service with ID provided in header does not exist.');
    }

    private function setFailResponse(RequestEvent $event, string $details): void
    {
        $response = new SimpleGenericResponse(Response::HTTP_FORBIDDEN, $details);
        $jsonResponse = new JsonResponse($response, Response::HTTP_FORBIDDEN);

        $event->setResponse($jsonResponse);
    }
}
