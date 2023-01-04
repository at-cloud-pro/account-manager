<?php

declare(strict_types=1);

namespace App\User\UI\Command;

use App\User\Domain\Event\UserConfirmedEmailEvent;
use App\User\Domain\Event\UserPasswordWasChangedEvent;
use App\User\Domain\Event\UserWasCreatedEvent;
use App\User\Domain\Service\UserFactory\UserRegistrationSource;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:accounts:recreate-events',
    description: 'Recreate events for users that do not have any events',
)]
final class RecreateUserEventsCommand extends Command
{
    private readonly UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;

        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $allUsers = $this->userRepository->findAll();
        $usersToFillEvents = array_filter($allUsers, fn (User $user) => 0 === $user->getEvents()->count());

        if (0 === count($usersToFillEvents)) {
            $io->success('All users have at least one event each. Nothing to do, exiting.');

            return Command::SUCCESS;
        }

        $io->info(sprintf('Found %d users without events.', count($usersToFillEvents)));

        foreach ($usersToFillEvents as $user) {
            $this->fillEventsForUser($user);
        }

        $io->success('Events were filled for all mentioned above accounts.');

        return Command::SUCCESS;
    }

    private function fillEventsForUser(User $user): void
    {
        $events = new ArrayCollection();

        $userRegistrationSource = UserRegistrationSource::from($user->getRegistrationSource());
        $userWasCreatedEvent = new UserWasCreatedEvent(
            $user,
            $user->getEmail(),
            $userRegistrationSource,
            $user->getCreatedAt()
        );

        $passwordLastChanged = $user->getPasswordLastChange() ?? $user->getCreatedAt();
        $userPasswordWasChangedEvent = new UserPasswordWasChangedEvent($user, $passwordLastChanged);

        $events->add($userWasCreatedEvent);
        $events->add($userPasswordWasChangedEvent);

        if (in_array(UserRole::UserWithVerifiedEmail, $user->listRoles(), true)) {
            $userHasVerifiedEmailEvent = new UserConfirmedEmailEvent($user, new \DateTimeImmutable());
            $events->add($userHasVerifiedEmailEvent);
        }

        $user->setEvents($events);
        $this->userRepository->add($user, true);
    }
}
