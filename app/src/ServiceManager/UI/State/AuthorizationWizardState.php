<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\State;

use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use Symfony\Component\HttpFoundation\RequestStack;

final class AuthorizationWizardState
{
    private const AUTHORIZATION_TYPE_SESSION_KEY = 'authorization_wizard_type';
    private const AUTHORIZATION_CONTEXT_SESSION_KEY = 'authorization_wizard_context';

    private RequestStack $requestStack;

    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    public function init(): void
    {
        $session = $this->requestStack->getSession();
        $session->set(self::AUTHORIZATION_TYPE_SESSION_KEY, null);
        $session->set(self::AUTHORIZATION_CONTEXT_SESSION_KEY, null);
    }

    public function saveAuthorizationType(AuthorizationType $type): void
    {
        $typeAsString = $type->value;

        $session = $this->requestStack->getSession();
        $session->set(self::AUTHORIZATION_TYPE_SESSION_KEY, $typeAsString);
    }

    public function saveAuthorizationContext(AuthorizationContext $context): void
    {
        $session = $this->requestStack->getSession();
        $session->set(self::AUTHORIZATION_CONTEXT_SESSION_KEY, $context->toArray());
    }

    public function clear(): void
    {
        $session = $this->requestStack->getSession();
        $session->remove(self::AUTHORIZATION_TYPE_SESSION_KEY);
        $session->remove(self::AUTHORIZATION_CONTEXT_SESSION_KEY);
    }

    public function getContext(): AuthorizationContext|null
    {
        $session = $this->requestStack->getSession();
        $contextAsArray = $session->get(self::AUTHORIZATION_CONTEXT_SESSION_KEY);

        if (null === $contextAsArray) {
            return null;
        }

        return AuthorizationContext::fromArray($contextAsArray);
    }

    public function getType(): AuthorizationType|null
    {
        $session = $this->requestStack->getSession();
        $typeValue = $session->get(self::AUTHORIZATION_TYPE_SESSION_KEY);
        if (null === $typeValue) {
            return null;
        }

        return AuthorizationType::from($typeValue);
    }

    public function isTypeSet(): bool
    {
        $session = $this->requestStack->getSession();

        return null !== $session->get(self::AUTHORIZATION_TYPE_SESSION_KEY);
    }
}
