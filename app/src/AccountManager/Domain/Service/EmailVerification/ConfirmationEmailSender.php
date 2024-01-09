<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\EmailVerification;

use App\AccountManager\Domain\Service\EmailVerification\Exception\EmailAlreadySentException;
use App\AccountManager\Domain\Service\Mailer\ConfirmEmailAddressEmailBuilderInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\EmailConfirmation\ConfirmEmailCode;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\ConfirmEmailCodeRepository;
use App\Common\Domain\Service\DateTime\DateTimeFactoryInterface;
use App\Common\Domain\Service\RandomNumberGenerator\RandomNumberGeneratorInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;

final readonly class ConfirmationEmailSender implements ConfirmationEmailSenderInterface
{
    public function __construct(
        private ConfirmEmailCodeRepository $confirmEmailCodeRepository,
        private RandomNumberGeneratorInterface $randomNumberGenerator,
        private DateTimeFactoryInterface $dateTimeFactory,
        private MailerInterface $mailer,
        private ConfirmEmailAddressEmailBuilderInterface $emailBuilder
    ) {}

    /**
     * @throws EmailAlreadySentException
     * @throws TransportExceptionInterface
     */
    public function sendVerificationEmail(User $user): void
    {
        if (!$this->canSendNextEmail($user)) {
            throw EmailAlreadySentException::waitForReturn();
        }

        $randomNumber = $this->randomNumberGenerator->generateAsString(6);

        $confirmationCode = new ConfirmEmailCode($randomNumber->toString(), $user, $this->dateTimeFactory->now());
        $this->confirmEmailCodeRepository->add($confirmationCode);

        $email = $this->emailBuilder->build($user, $randomNumber);
        $this->mailer->send($email);
    }

    public function canSendNextEmail(User $user): bool
    {
        $lastMessage = $this->confirmEmailCodeRepository->findOneBy(
            ['user' => $user],
            ['createdAt' => 'DESC']
        );

        // no email sent to this user
        if (null === $lastMessage) {
            return true;
        }

        $now = $this->dateTimeFactory->now();
        $lastSentTime = $lastMessage->getCreatedAt();

        $minimumLeaseTime = $lastSentTime->modify('+ 15 minutes');

        return $minimumLeaseTime->getTimestamp() < $now->getTimestamp();
    }
}
