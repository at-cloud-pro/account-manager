<?php

declare(strict_types=1);

namespace App\ExternalService\Infrastructure\Doctrine\Fixture;

use App\ExternalService\Domain\ExternalServiceStatus;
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
            Uuid::fromString('4958ec02-a358-415a-b423-8ec6bc13fa33'),
            'http://dev.mock-domain-1.com',
            '/mock-url-1',
            'dev'
        );

        $env2 = new ExternalServiceEnvironment(
            Uuid::fromString('a0c2c599-6f8c-481c-8f7b-1c4a2c64da24'),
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
            Uuid::fromString('bbf6febb-2276-450b-989d-c7322fd93f2a'),
            'http://localhost',
            '/mock-url-3',
            'dev'
        );
        $env4 = new ExternalServiceEnvironment(
            Uuid::fromString('9a3d5c2c-6d92-48fe-a97c-83ce6cb08f26'),
            'http://stage.mock-domain-2.com',
            '/mock-url-4',
            'stage'
        );

        $env5 = new ExternalServiceEnvironment(
            Uuid::fromString('33e3cc2f-a5fb-4b1b-a48c-7a194f131359'),
            'https://mock-domain-3.com',
            '/mock-url-5',
            'prod'
        );

        $service2->addEnvironment($env3);
        $service2->addEnvironment($env4);
        $service2->addEnvironment($env5);

        $manager->persist($service2);
        $this->addReference($service2->getId()->toRfc4122(), $service2);

        $service3 = new ExternalService(
            Uuid::fromString('f855f0dc-cca5-41b6-abe7-3510acbca887'),
            'Mock MockService 3',
            'mock_service_3',
        );

        $env6 = new ExternalServiceEnvironment(
            Uuid::fromString('fab3a954-8c71-42c2-972f-127dd2e9d788'),
            'https://mock-domain-3.com',
            '/mock-url-6',
            'prod'
        );

        $service3->addEnvironment($env6);
        $service3->updateStatus(ExternalServiceStatus::inactive());
        $manager->persist($service3);
        $this->addReference($service3->getId()->toRfc4122(), $service3);

        $manager->flush();
    }
}
