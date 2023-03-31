<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Doctrine\Fixture;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

final class ExternalServiceFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $service1 = new ExternalService(
            Uuid::fromString('942374d2-57d5-4deb-80c6-68713b3dbcd9'),
            'Mock MockService 1',
            'mock_service_1'
        );

        $env1 = new ExternalServiceEnvironment(
            'http://dev.mock-domain-1.com',
            '/mock-url-1',
            'dev'
        );

        $env2 = new ExternalServiceEnvironment(
            'https://mock-domain-1.com',
            '/mock-url-2',
            'prod',
        );

        $service1->addEnvironment($env1);
        $service1->addEnvironment($env2);

        $manager->persist($service1);
        $this->addReference($service1->getId()->toRfc4122(), $service1);

        $service2 = new ExternalService(
            Uuid::fromString('e01ab6f5-782d-4af2-a188-56d14958d986'),
            'Mock MockService 2',
            'mock_service_2',
        );

        $env3 = new ExternalServiceEnvironment(
            'http://localhost',
            '/mock-url-3',
            'dev'
        );
        $env4 = new ExternalServiceEnvironment(
            'http://stage.mock-domain-2.com',
            '/mock-url-4',
            'stage'
        );

        $env5 = new ExternalServiceEnvironment(
            'https://mock-domain-3.com',
            '/mock-url-5',
            'prod'
        );

        $service2->addEnvironment($env3);
        $service2->addEnvironment($env4);
        $service2->addEnvironment($env5);

        $manager->persist($service2);
        $this->addReference($service2->getId()->toRfc4122(), $service2);

        $manager->flush();
    }
}
