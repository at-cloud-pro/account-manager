<?php

declare(strict_types=1);

namespace App\User\UI\Command;

use App\User\Domain\Service\UserFactory\UserFactoryInterface;
use App\User\Domain\Service\UserFactory\UserRegistrationSource;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Uid\Uuid;

#[AsCommand(
    name: 'app:accounts:create-initial',
    description: 'Create initial account to be able to log in with it once fixtures are not loaded',
)]
final class CreateInitialAccountCommand extends Command
{
    private const EMAIL_DOMAIN = 'example.com';
    private UserRepository $userRepository;
    private UserFactoryInterface $userFactory;

    public function __construct(UserRepository $userRepository, UserFactoryInterface $userFactory)
    {
        $this->userRepository = $userRepository;
        $this->userFactory = $userFactory;

        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $userUuid = Uuid::v4();
        $userEmailGeneric = Uuid::v4();
        $userEmail = sprintf('%s@%s', $userEmailGeneric->toRfc4122(), self::EMAIL_DOMAIN);
        $userPassword = Uuid::v4();

        $account = $this->userFactory->createNew(
            $userUuid,
            'Initial Admin Account',
            $userEmail,
            $userPassword->toRfc4122(),
            ['ROLE_USER', 'ROLE_ADMIN'],
            UserRegistrationSource::INITIAL_ACCOUNT
        );

        $account->setRoles([...$account->getRoles(), UserRole::ROLE_EMAIL_VERIFIED]);

        $this->userRepository->add($account, true);

        $io->success('Created an initial admin user with credentials:');
        $io->horizontalTable(
            ['email', 'password'],
            [[$userEmail, $userPassword->toRfc4122()]]
        );

        $io->text('Recommended actions for now:');
        $io->listing([
            'sign in using GUI to your newly created Initial Admin Account',
            'create a new, fresh personal account',
            'sign out of initial admin account and sign in to personal account',
            'disable initial admin account on Account Manager page',
        ]);
        $io->warning('Using initial admin as main account is highly not recommended.');

        return Command::SUCCESS;
    }
}
