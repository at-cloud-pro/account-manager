<?php

declare(strict_types=1);

namespace App\ServiceManager\Infrastructure\Doctrine\Fixture;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Fixture\TestActorsFixture;
use App\Common\Domain\Domain;
use App\Common\Domain\DomainList;
use App\Common\Domain\Email;
use App\Common\Domain\EmailList;
use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Factory\AuthorizationContextBuilder;
use App\ServiceManager\Domain\Authorization\Factory\AuthorizationStrategyFactory;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use App\ServiceManager\Domain\Description\EmptyServiceDescription;
use App\ServiceManager\Domain\Description\ServiceDescription;
use App\ServiceManager\Domain\Role\Description\EmptyRoleDescription;
use App\ServiceManager\Domain\Role\Description\RoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use App\ServiceManager\Domain\ServiceBoardMemberType;
use App\ServiceManager\Domain\ServiceEnvironmentType;
use App\ServiceManager\Domain\ServiceStatus;
use App\ServiceManager\Domain\ServiceTag;
use App\ServiceManager\Domain\ServiceTagList;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceBoard;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

final class ServiceFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        /** @var User $susanTheServiceOwner */
        $susanTheServiceOwner = $this->getReference('susan.doe@example.com', User::class);

        $this->loadMockService1($manager, $susanTheServiceOwner);
        $this->loadMockService2($manager, $susanTheServiceOwner);
        $this->loadMockService3($manager, $susanTheServiceOwner);
        $this->loadMockService4($manager, $susanTheServiceOwner);
        $this->loadMockService5($manager, $susanTheServiceOwner);
        $this->loadMockService6($manager, $susanTheServiceOwner);
        $this->loadMockService7($manager, $susanTheServiceOwner);
        $this->loadMockService8($manager, $susanTheServiceOwner);

        $manager->flush();
    }

    /** @return array<class-string<FixtureInterface>> */
    public function getDependencies(): array
    {
        return [TestActorsFixture::class];
    }

    public function loadMockService1(ObjectManager $manager, User $owner): void
    {
        $service1 = new Service(
            Uuid::fromString('942374d2-57d5-4deb-80c6-68713b3dbcd9'),
            'Mock MockService 1',
            'mock_service_1',
            $owner
        );

        $description = new ServiceDescription('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eleifend tortor non ornare feugiat. Vestibulum varius at eros id accumsan.');
        $service1->setDescription($description);

        $tagsList = new ServiceTagList();
        $tagsList->add(new ServiceTag('fixture-data'));
        $tagsList->add(new ServiceTag('example-tag'));
        $service1->setTags($tagsList);

        $env1 = new ServiceEnvironment(
            Uuid::fromString('4958ec02-a358-415a-b423-8ec6bc13fa33'),
            'http://dev.mock-domain-1.com',
            '/mock-url-1',
            'dev',
            ServiceEnvironmentType::Development
        );

        $env2 = new ServiceEnvironment(
            Uuid::fromString('a0c2c599-6f8c-481c-8f7b-1c4a2c64da24'),
            'https://mock-domain-2.com',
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
    }

    public function loadMockService2(ObjectManager $manager, User $owner): void
    {
        $service2 = new Service(
            Uuid::fromString('e01ab6f5-782d-4af2-a188-56d14958d986'),
            'Mock MockService 2',
            'mock_service_2',
            $owner,
        );

        $description = new ServiceDescription('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eleifend tortor non ornare feugiat. Vestibulum varius at eros id accumsan.');
        $service2->setDescription($description);
        $tagsList = new ServiceTagList();

        $tagsList->add(new ServiceTag('fixture-data'));
        $tagsList->add(new ServiceTag('example-tag'));
        $service2->setTags($tagsList);

        $env3 = new ServiceEnvironment(
            Uuid::fromString('bbf6febb-2276-450b-989d-c7322fd93f2a'),
            'http://localhost',
            '/mock-url-3',
            'dev',
            ServiceEnvironmentType::Development
        );
        $env4 = new ServiceEnvironment(
            Uuid::fromString('9a3d5c2c-6d92-48fe-a97c-83ce6cb08f26'),
            'http://stage.mock-domain-4.com',
            '/mock-url-4',
            'stage',
            ServiceEnvironmentType::Development
        );

        $env5 = new ServiceEnvironment(
            Uuid::fromString('33e3cc2f-a5fb-4b1b-a48c-7a194f131359'),
            'https://mock-domain-5.com',
            '/mock-url-5',
            'prod',
            ServiceEnvironmentType::Production
        );

        $service2->addEnvironment($env3);
        $service2->addEnvironment($env4);
        $service2->addEnvironment($env5);

        $manager->persist($service2);
        $this->addReference($service2->getId()->toRfc4122(), $service2);
    }

    public function loadMockService3(ObjectManager $manager, User $owner): void
    {
        $service3 = new Service(
            Uuid::fromString('f855f0dc-cca5-41b6-abe7-3510acbca887'),
            'Mock MockService 3',
            'mock_service_3',
            $owner
        );

        $description = new ServiceDescription('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eleifend tortor non ornare feugiat. Vestibulum varius at eros id accumsan.');
        $service3->setDescription($description);

        $tagsList = new ServiceTagList();
        $tagsList->add(new ServiceTag('fixture-data'));
        $tagsList->add(new ServiceTag('example-tag'));
        $service3->setTags($tagsList);

        $env6 = new ServiceEnvironment(
            Uuid::fromString('fab3a954-8c71-42c2-972f-127dd2e9d788'),
            'https://mock-domain-6.com',
            '/mock-url-6',
            'prod',
            ServiceEnvironmentType::Production
        );

        $service3->addEnvironment($env6);
        $service3->updateStatus(ServiceStatus::inactive());

        $manager->persist($service3);
        $this->addReference($service3->getId()->toRfc4122(), $service3);
    }

    public function loadMockService4(ObjectManager $manager, User $owner): void
    {
        $service4 = new Service(
            Uuid::fromString('1fb2619a-8aa5-4928-9f98-953fac7b283c'),
            'Mock MockService 4',
            'mock_service_4',
            $owner
        );

        $description = new ServiceDescription('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eleifend tortor non ornare feugiat. Vestibulum varius at eros id accumsan.');
        $service4->setDescription($description);

        $tagsList = new ServiceTagList();
        $tagsList->add(new ServiceTag('fixture-data'));
        $tagsList->add(new ServiceTag('example-tag'));
        $service4->setTags($tagsList);

        $env7 = new ServiceEnvironment(
            Uuid::fromString('e76247fa-362b-4223-8fe5-b889741d5678'),
            'https://mock-domain-7.com',
            '/mock-url-7',
            'prod',
            ServiceEnvironmentType::Production
        );
        $service4->addEnvironment($env7);

        $emailListForService4 = new EmailList();
        $emailListForService4->add(new Email('albert.doe@example.com'));
        $domainListForService4 = new DomainList();
        $domainListForService4->add(new Domain('another-example.com'));
        $strategyForService4 = AuthorizationStrategyFactory::createFromTypeAndContext(
            AuthorizationType::ALLOW_ALL,
            (new AuthorizationContextBuilder())
                ->addEmails($emailListForService4)
                ->addEmailDomains($domainListForService4)
                ->getInstance()
        );
        $service4->setAuthorizationStrategy($strategyForService4);

        $manager->persist($service4);
        $this->addReference($service4->getId()->toRfc4122(), $service4);
    }

    public function loadMockService5(ObjectManager $manager, User $owner): void
    {
        $service5 = new Service(
            Uuid::fromString('b1e007d5-f401-484d-b733-8a7a24d326cf'),
            'Mock MockService 5',
            'mock_service_5',
            $owner
        );

        $description = new ServiceDescription('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eleifend tortor non ornare feugiat. Vestibulum varius at eros id accumsan.');
        $service5->setDescription($description);

        $tagsList = new ServiceTagList();
        $tagsList->add(new ServiceTag('fixture-data'));
        $tagsList->add(new ServiceTag('example-tag'));
        $service5->setTags($tagsList);

        $env8 = new ServiceEnvironment(
            Uuid::fromString('8f6c0366-0623-40c6-80f9-674918cbdbde'),
            'https://mock-domain-8.com',
            '/mock-url-8',
            'prod',
            ServiceEnvironmentType::Production
        );
        $service5->addEnvironment($env8);

        $emailListForService5 = new EmailList();
        $emailListForService5->add(new Email('albert.doe@example.com'));
        $domainListForService5 = new DomainList();
        $domainListForService5->add(new Domain('another-example.com'));
        $strategyForService5 = AuthorizationStrategyFactory::createFromTypeAndContext(
            AuthorizationType::DENY_ALL,
            (new AuthorizationContextBuilder())
                ->addEmails($emailListForService5)
                ->addEmailDomains($domainListForService5)
                ->getInstance()
        );
        $service5->setAuthorizationStrategy($strategyForService5);

        $manager->persist($service5);
        $this->addReference($service5->getId()->toRfc4122(), $service5);
    }

    public function loadMockService6(ObjectManager $manager, User $owner): void
    {
        $service6 = new Service(
            Uuid::fromString('2cd114f0-9b94-40d3-a18c-01ab2ce93f53'),
            'Mock MockService 6',
            'mock_service_6',
            $owner
        );

        $description = new ServiceDescription('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eleifend tortor non ornare feugiat. Vestibulum varius at eros id accumsan.');
        $service6->setDescription($description);

        $tagsList = new ServiceTagList();
        $tagsList->add(new ServiceTag('fixture-data'));
        $tagsList->add(new ServiceTag('example-tag'));
        $service6->setTags($tagsList);

        $env9 = new ServiceEnvironment(
            Uuid::fromString('e1f07a2a-c1fe-4679-af08-4aed18d1b4bf'),
            'https://mock-domain-9.com',
            '/mock-url-9',
            'prod',
            ServiceEnvironmentType::Production
        );
        $service6->addEnvironment($env9);

        $strategyForService6 = AuthorizationStrategyFactory::createFromTypeAndContext(
            AuthorizationType::DENY_ALL,
            new AuthorizationContext()
        );
        $service6->setAuthorizationStrategy($strategyForService6);

        $manager->persist($service6);
        $this->addReference($service6->getId()->toRfc4122(), $service6);
    }

    public function loadMockService7(ObjectManager $manager, User $owner): void
    {
        $service7 = new Service(
            Uuid::fromString('2c84e721-653e-491c-aefb-25ad91dd2946'),
            'Mock MockService 7',
            'mock_service_7',
            $owner
        );

        $description = new EmptyServiceDescription();
        $service7->setDescription($description);

        $tagsList = new ServiceTagList();
        $tagsList->add(new ServiceTag('fixture-data'));
        $tagsList->add(new ServiceTag('example-tag'));
        $service7->setTags($tagsList);

        $env10 = new ServiceEnvironment(
            Uuid::fromString('a5cc1ff7-adab-46f4-bd43-90480fb27843'),
            'https://mock-domain-10.com',
            '/mock-url-10',
            'prod',
            ServiceEnvironmentType::Production
        );
        $service7->addEnvironment($env10);
        $service7->enableRoleAuthorization();

        $manager->persist($service7);
        $this->addReference($service7->getId()->toRfc4122(), $service7);

        /** @var User $albert */
        $albert = $this->getReference('albert.doe@example.com');
        $albertMember = new ServiceBoard(
            Uuid::fromString('affeadd8-6140-4354-ad4e-38c8f2de17a9'),
            $albert,
            $service7,
            ServiceBoardMemberType::Manager
        );
        $manager->persist($albertMember);
    }

    public function loadMockService8(ObjectManager $manager, User $owner): void
    {
        $service = new Service(
            Uuid::fromString('ba47ebe7-7b17-4259-8867-929d5797ed0f'),
            'Mock MockService 8',
            'mock_service_8',
            $owner
        );

        $env1 = new ServiceEnvironment(
            Uuid::fromString('6782f49e-b8e6-4086-9f00-3ec975b159b6'),
            'http://dev.mock-domain-8.com',
            '/mock-url-8',
            'dev',
            ServiceEnvironmentType::Production
        );
        $service->addEnvironment($env1);

        $tagsList = new ServiceTagList();
        $tagsList->add(new ServiceTag('fixture-data'));
        $tagsList->add(new ServiceTag('example-tag'));
        $service->setTags($tagsList);

        $manager->persist($service);
        $this->addReference($service->getId()->toRfc4122(), $service);

        /** @var User $albert */
        $albert = $this->getReference('albert.doe@example.com');
        $albertMember = new ServiceBoard(
            Uuid::fromString('a434012e-0697-455c-9676-d431896724ae'),
            $albert,
            $service,
            ServiceBoardMemberType::Manager
        );

        /** @var User $rita */
        $rita = $this->getReference('rita.doe@example.com');
        $ritaMember = new ServiceBoard(
            Uuid::fromString('10618514-3c79-4c45-9e0a-574364906bb3'),
            $rita,
            $service,
            ServiceBoardMemberType::Manager
        );

        $manager->persist($albertMember);
        $manager->persist($ritaMember);

        $service->enableRoleAuthorization();
        $service->assignRole(
            Uuid::fromString('488b954b-880e-4b31-8a21-b7d61ddabc96'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new EmptyRoleDescription(),
            true
        );

        $service->assignRole(
            Uuid::fromString('b3cbe5aa-b242-4fa7-933a-c0393d059690'),
            new RoleFriendlyName('Admin user'),
            new RoleApiValue('ROLE_ADMIN'),
            new RoleDescription('Lorem ipsum dolor sit amet.'),
            false
        );

        $service->assignRole(
            Uuid::fromString('5bd1cdb8-e023-4f49-85da-ba53e0816ec8'),
            new RoleFriendlyName('Content creator'),
            new RoleApiValue('ROLE_CONTENT_CREATOR'),
            new RoleDescription('This is a role for creating content.'),
            false
        );

        $service->assignRole(
            Uuid::fromString('884b25be-817c-4e72-9a7f-2197c45c43c2'),
            new RoleFriendlyName('Content editor'),
            new RoleApiValue('ROLE_CONTENT_EDITOR'),
            new RoleDescription('This is a role for editing content.'),
            false
        );

        $service->assignRole(
            Uuid::fromString('06b371df-70dc-4c0c-99fa-14f924030754'),
            new RoleFriendlyName('Content viewer'),
            new RoleApiValue('ROLE_CONTENT_VIEWER'),
            new RoleDescription('This is a role for viewing content.'),
            false
        );
        $manager->persist($service);
    }
}
