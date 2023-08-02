<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Fixture;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Fixture\TestActorsFixture;
use App\ServiceManager\Domain\ServiceBoardMemberType;
use App\ServiceManager\Domain\ServiceEnvironmentType;
use App\ServiceManager\Domain\ServiceStatus;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

final class ServiceFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        /** @var User $susanTheServiceOwner */
        $susanTheServiceOwner = $this->getReference('susan.doe@example.com', User::class);

        $service1 = new Service(
            Uuid::fromString('942374d2-57d5-4deb-80c6-68713b3dbcd9'),
            'Mock MockService 1',
            'mock_service_1',
            $susanTheServiceOwner
        );

        $env1 = new ServiceEnvironment(
            Uuid::fromString('4958ec02-a358-415a-b423-8ec6bc13fa33'),
            'http://dev.mock-domain-1.com',
            '/mock-url-1',
            'dev',
            ServiceEnvironmentType::Development
        );

        $env2 = new ServiceEnvironment(
            Uuid::fromString('a0c2c599-6f8c-481c-8f7b-1c4a2c64da24'),
            'https://mock-domain-1.com',
            '/mock-url-2',
            'prod',
            ServiceEnvironmentType::Production
        );

        $service1->addEnvironment($env1);
        $service1->addEnvironment($env2);

        $manager->persist($service1);
        $this->addReference($service1->getId()->toRfc4122(), $service1);

        /** @var User $albert */
        $albert = $this->getReference('albert.doe@example.com');
        $albertMember = new ServiceBoard(
            Uuid::fromString('91641e56-f52e-47e9-b58d-e217815aac89'),
            $albert,
            $service1,
            ServiceBoardMemberType::Manager
        );

        /** @var User $rita */
        $rita = $this->getReference('rita.doe@example.com');
        $ritaMember = new ServiceBoard(
            Uuid::fromString('620b3cc4-d86f-43c8-8604-46dbae558b98'),
            $rita,
            $service1,
            ServiceBoardMemberType::Manager
        );

        $manager->persist($albertMember);
        $manager->persist($ritaMember);

        $service2 = new Service(
            Uuid::fromString('e01ab6f5-782d-4af2-a188-56d14958d986'),
            'Mock MockService 2',
            'mock_service_2',
            $susanTheServiceOwner,
        );

        $env3 = new ServiceEnvironment(
            Uuid::fromString('bbf6febb-2276-450b-989d-c7322fd93f2a'),
            'http://localhost',
            '/mock-url-3',
            'dev',
            ServiceEnvironmentType::Development
        );
        $env4 = new ServiceEnvironment(
            Uuid::fromString('9a3d5c2c-6d92-48fe-a97c-83ce6cb08f26'),
            'http://stage.mock-domain-2.com',
            '/mock-url-4',
            'stage',
            ServiceEnvironmentType::Development
        );

        $env5 = new ServiceEnvironment(
            Uuid::fromString('33e3cc2f-a5fb-4b1b-a48c-7a194f131359'),
            'https://mock-domain-3.com',
            '/mock-url-5',
            'prod',
            ServiceEnvironmentType::Production
        );

        $service2->addEnvironment($env3);
        $service2->addEnvironment($env4);
        $service2->addEnvironment($env5);

        $manager->persist($service2);
        $this->addReference($service2->getId()->toRfc4122(), $service2);

        $service3 = new Service(
            Uuid::fromString('f855f0dc-cca5-41b6-abe7-3510acbca887'),
            'Mock MockService 3',
            'mock_service_3',
            $susanTheServiceOwner
        );

        $env6 = new ServiceEnvironment(
            Uuid::fromString('fab3a954-8c71-42c2-972f-127dd2e9d788'),
            'https://mock-domain-3.com',
            '/mock-url-6',
            'prod',
            ServiceEnvironmentType::Production
        );

        $service3->addEnvironment($env6);
        $service3->updateStatus(ServiceStatus::inactive());
        $manager->persist($service3);
        $this->addReference($service3->getId()->toRfc4122(), $service3);

        $manager->flush();
    }

    /** @return class-string[] */
    public function getDependencies(): array
    {
        return [TestActorsFixture::class];
    }
}
