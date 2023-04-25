<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Command;

use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:service:fill-service-owners',
    description: 'Fill services with owners.',
)]
final class FillServiceOwnersCommand extends Command
{
    private readonly UserRepository $userRepository;
    private readonly ExternalServiceRepository $externalServiceRepository;

    public function __construct(UserRepository $userRepository, ExternalServiceRepository $externalServiceRepository)
    {
        parent::__construct();
        $this->userRepository = $userRepository;
        $this->externalServiceRepository = $externalServiceRepository;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $desiredAdminEmail = $input->getArgument('email');
        $user = $this->userRepository->findOneBy(['email' => $desiredAdminEmail]);

        if (!$user instanceof User) {
            $io->error('Account with given e-mail address does not exist.');

            return Command::FAILURE;
        }

        if (!$user->hasRole(UserRole::Administrator)) {
            $io->error('Account with given e-mail is not an admin account.');

            return Command::FAILURE;
        }

        $services = $this->externalServiceRepository->findAll();

        $changedServices = 0;
        foreach ($services as $service) {
            if (null !== $service->getOwner()) {
                continue;
            }

            $service->changeOwner($user);
            $this->externalServiceRepository->save($service, true);

            ++$changedServices;
        }

        if (0 === $changedServices) {
            $io->info('No services without an owner found.');

            return Command::SUCCESS;
        }

        $io->success("Successfully added user {$user->getEmail()} as an owner for services without owner ({$changedServices} total)");

        return Command::SUCCESS;
    }

    protected function configure(): void
    {
        $this->addArgument(
            'email',
            InputArgument::REQUIRED,
            'Pass email belonging to service admin'
        );
    }
}
