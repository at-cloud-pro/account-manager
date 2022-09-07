<?php

declare(strict_types=1);

namespace App\Fixture;

use App\Entity\ExternalService;
use App\Entity\ExternalServiceEnvironment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class ExternalServiceFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        $service1 = new ExternalService(
            'Mock MockService 1',
            'mock_service_1'
        );

        $env1 = new ExternalServiceEnvironment(
            'dev',
            'http://dev.mock-domain-1.com',
            '/mock-url-1'
        );

        $env2 = new ExternalServiceEnvironment(
            'prod',
            'https://mock-domain-1.com',
            '/mock-url-2'
        );

        $service1->addEnvironment($env1);
        $service1->addEnvironment($env2);

        $manager->persist($service1);

        $service2 = new ExternalService(
            'Mock MockService 2',
            'mock_service_2',
        );

        $env3 = new ExternalServiceEnvironment(
            'dev',
            'http://localhost',
            '/mock-url-3'
        );
        $env4 = new ExternalServiceEnvironment(
            'stage',
            'http://stage.mock-domain-2.com',
            '/mock-url-4'
        );

        $env5 = new ExternalServiceEnvironment(
            'prod',
            'https://mock-domain-3.com',
            '/mock-url-5'
        );

        $service2->addEnvironment($env3);
        $service2->addEnvironment($env4);
        $service2->addEnvironment($env5);

        $manager->flush();
    }
}
