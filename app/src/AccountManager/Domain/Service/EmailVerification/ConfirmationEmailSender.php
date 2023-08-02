<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\EmailVerification;

use App\AccountManager\Domain\Service\EmailVerification\Exception\EmailAlreadySentException;
use App\AccountManager\Infrastructure\Doctrine\Entity\EmailConfirmation\ConfirmEmailCode;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\ConfirmEmailCodeRepository;
use App\Common\Domain\Service\DateTime\DateTimeFactoryInterface;
use App\Common\Domain\Service\Mailer\EmailBuilder\ConfirmEmailBuilder;
use App\Common\Domain\Service\RandomNumberGenerator\RandomNumberGeneratorInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

final class ConfirmationEmailSender implements ConfirmationEmailSenderInterface
{
    private ConfirmEmailCodeRepository $confirmEmailCodeRepository;
    private DateTimeFactoryInterface $dateTimeFactory;
    private MailerInterface $mailer;
    private RandomNumberGeneratorInterface $randomNumberGenerator;

    public function __construct(
        ConfirmEmailCodeRepository $confirmEmailCodeRepository,
        RandomNumberGeneratorInterface $randomNumberGenerator,
        DateTimeFactoryInterface $dateTimeFactory,
        MailerInterface $mailer
    ) {
        $this->confirmEmailCodeRepository = $confirmEmailCodeRepository;
        $this->randomNumberGenerator = $randomNumberGenerator;
        $this->dateTimeFactory = $dateTimeFactory;
        $this->mailer = $mailer;
    }

    public function send(Email $email): void
    {
        $this->mailer->send($email);
    }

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

        $email = ConfirmEmailBuilder::buildEmail($user, $randomNumber);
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
