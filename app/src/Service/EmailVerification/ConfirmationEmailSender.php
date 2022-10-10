<?php

declare(strict_types=1);

namespace App\Service\EmailVerification;

use App\Entity\VerifyEmailCode;
use App\Repository\VerifyEmailCodeRepository;
use App\Service\DateTime\DateTimeFactoryInterface;
use App\Service\EmailVerification\Exception\EmailAlreadySentException;
use App\Service\Mailer\EmailBuilder\ConfirmEmailBuilder;
use App\Service\RandomNumberGenerator\RandomNumberGeneratorInterface;
use App\User\Infrastructure\Doctrine\Entity\User;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

final class ConfirmationEmailSender implements ConfirmationEmailSenderInterface
{
    private VerifyEmailCodeRepository $verifyEmailCodeRepository;
    private DateTimeFactoryInterface $dateTimeFactory;
    private MailerInterface $mailer;
    private RandomNumberGeneratorInterface $randomNumberGenerator;

    public function __construct(
        VerifyEmailCodeRepository $verifyEmailCodeRepository,
        RandomNumberGeneratorInterface $randomNumberGenerator,
        DateTimeFactoryInterface $dateTimeFactory,
        MailerInterface $mailer
    ) {
        $this->verifyEmailCodeRepository = $verifyEmailCodeRepository;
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

        $verifyCodeEntry = new VerifyEmailCode($randomNumber->toString(), $user, $this->dateTimeFactory->now());
        $this->verifyEmailCodeRepository->add($verifyCodeEntry);

        $email = ConfirmEmailBuilder::buildEmail($user, $randomNumber);
        $this->mailer->send($email);
    }

    public function canSendNextEmail(User $user): bool
    {
        $lastMessage = $this->verifyEmailCodeRepository->findOneBy(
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
