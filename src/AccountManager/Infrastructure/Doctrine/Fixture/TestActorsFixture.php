<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Doctrine\Fixture;

use App\AccountManager\Domain\Service\UserFactory\UserFactoryInterface;
use App\AccountManager\Domain\UserRegistrationSource;
use App\AccountManager\Domain\UserRole;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

final class TestActorsFixture extends Fixture
{
    private const string EXAMPLE_2FA_SECRET = 'FDFF3DET2XMVDDBPWCRNBKE22KZUAL4R2RREMPWU2CLJ3B4DLVMQ';

    private readonly UserFactoryInterface $userFactory;

    public function __construct(UserFactoryInterface $userFactory)
    {
        $this->userFactory = $userFactory;
    }

    public function load(ObjectManager $manager): void
    {
        $john = $this->userFactory->createNew(
            Uuid::fromString('44ac01e2-25bd-4ca4-b709-cd09ff584d73'),
            'John Doe',
            'john.doe@example.com',
            'awesomejoe',
            [UserRole::User, UserRole::Administrator],
            UserRegistrationSource::FromAppFixtures
        );

        $john->confirmEmailAddress(new \DateTimeImmutable());
        $john->configureTwoFactorAuthentication(self::EXAMPLE_2FA_SECRET);
        $john->confirmTwoFactorAuthenticationSetupSuccess();

        $manager->persist($john);
        $this->setReference($john->getEmail()->toString(), $john);

        $alice = $this->userFactory->createNew(
            Uuid::fromString('c8200823-04a2-4bb7-b0e1-563e02bb9dda'),
            'Alice Doe',
            'alice.doe@example.com',
            'awesomealice',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $alice->confirmEmailAddress(new \DateTimeImmutable());
        $alice->configureTwoFactorAuthentication(self::EXAMPLE_2FA_SECRET);
        $alice->confirmTwoFactorAuthenticationSetupSuccess();

        $manager->persist($alice);
        $this->setReference($alice->getEmail()->toString(), $alice);

        $rick = $this->userFactory->createNew(
            Uuid::fromString('44a556d0-64fb-45dd-b320-082fc02ab8af'),
            'Rick Doe',
            'rick.doe@example.com',
            'awesomerick',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $rick->confirmEmailAddress(new \DateTimeImmutable());
        $rick->markAccountForRemoval($john);

        $manager->persist($rick);
        $this->setReference($rick->getEmail()->toString(), $rick);

        $susan = $this->userFactory->createNew(
            Uuid::fromString('d18634c0-30ad-4f0a-904d-ba9347617b08'),
            'Susan Doe',
            'susan.doe@example.com',
            'awesomesusan',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $susan->confirmEmailAddress(new \DateTimeImmutable());
        $susan->configureTwoFactorAuthentication(self::EXAMPLE_2FA_SECRET);
        $susan->confirmTwoFactorAuthenticationSetupSuccess();

        $manager->persist($susan);
        $this->setReference($susan->getEmail()->toString(), $susan);

        $carl = $this->userFactory->createNew(
            Uuid::fromString('b2f9fde9-4628-44de-aad1-de5bbd906107'),
            'Carl Doe',
            'carl.doe@example.com',
            'awesomecarl',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $carl->confirmEmailAddress(new \DateTimeImmutable());
        $carl->addRole(UserRole::ServiceCreator);

        $manager->persist($carl);
        $this->setReference($carl->getEmail()->toString(), $carl);

        $lisa = $this->userFactory->createNew(
            Uuid::fromString('21fc8b47-30b3-4671-b979-5905247ca199'),
            'Lisa Doe',
            'lisa.doe@example.com',
            'awesomelisa',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $lisa->confirmEmailAddress(new \DateTimeImmutable());
        $lisa->addRole(UserRole::LimitlessServiceCreator);

        $manager->persist($lisa);
        $this->setReference($lisa->getEmail()->toString(), $lisa);

        $thomas = $this->userFactory->createNew(
            Uuid::fromString('ca4eec95-1816-48a6-8714-805e289240cf'),
            'Thomas Doe',
            'thomas.doe@example.com',
            'awesomethomas',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $thomas->confirmEmailAddress(new \DateTimeImmutable());
        $thomas->addRole(UserRole::Administrator);
        $alice->configureTwoFactorAuthentication(self::EXAMPLE_2FA_SECRET);
        $alice->confirmTwoFactorAuthenticationSetupSuccess();

        $manager->persist($thomas);
        $this->setReference($thomas->getEmail()->toString(), $thomas);

        $albert = $this->userFactory->createNew(
            Uuid::fromString('a127c443-f049-4c56-9935-035f755146a5'),
            'Albert Doe',
            'albert.doe@example.com',
            'awesomealbert',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $albert->confirmEmailAddress(new \DateTimeImmutable());

        $manager->persist($albert);
        $this->setReference($albert->getEmail()->toString(), $albert);

        $rita = $this->userFactory->createNew(
            Uuid::fromString('b0ecc3be-f6a8-4ef3-86c9-263c7c3c9b17'),
            'Rita Doe',
            'rita.doe@example.com',
            'awesomerita',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $rita->confirmEmailAddress(new \DateTimeImmutable());

        $manager->persist($rita);
        $this->setReference($rita->getEmail()->toString(), $rita);

        $stephen = $this->userFactory->createNew(
            Uuid::fromString('5d0173be-b2e1-4699-b29b-f17b96bc8898'),
            'Stephen Doe',
            'stephen.doe@example.com',
            'awesomestephen',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $manager->persist($stephen);
        $this->setReference($stephen->getEmail()->toString(), $stephen);

        $karen = $this->userFactory->createNew(
            Uuid::fromString('cb684816-3a1f-4e27-b25a-2c19da58442f'),
            'Karen AnotherDoe',
            'karen@another-example.com',
            'awesomekaren',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $karen->confirmEmailAddress(new \DateTimeImmutable());

        $manager->persist($karen);
        $this->setReference($karen->getEmail()->toString(), $karen);

        $peter = $this->userFactory->createNew(
            Uuid::fromString('96170105-06eb-483d-975f-7ada51bac601'),
            'Peter Doe',
            'peter.doe@example.com',
            'awesomepeter',
            [UserRole::User],
            UserRegistrationSource::FromAppFixtures
        );

        $peter->confirmEmailAddress(new \DateTimeImmutable());
        $peter->forcePasswordChange();

        $manager->persist($peter);
        $this->setReference($peter->getEmail()->toString(), $peter);

        $manager->flush();
    }
}
