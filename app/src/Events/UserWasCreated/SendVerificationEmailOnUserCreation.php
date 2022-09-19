<?php

declare(strict_types=1);

namespace App\Events\UserWasCreated;

use App\Entity\VerifyEmailCode;
use App\Repository\UserRepository;
use App\Repository\VerifyEmailCodeRepository;
use App\Service\DateTime\DateTimeFactoryInterface;
use App\Service\RandomNumberGenerator\RandomNumberGeneratorInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

#[AsEventListener(event: UserWasCreated::class, method: 'whenUserWasCreated')]
final class SendVerificationEmailOnUserCreation
{
    private VerifyEmailCodeRepository $verifyEmailCodeRepository;
    private UserRepository $userRepository;
    private RandomNumberGeneratorInterface $randomNumberGenerator;
    private DateTimeFactoryInterface $dateTimeFactory;
    private MailerInterface $mailer;

    public function __construct(
        VerifyEmailCodeRepository $verifyEmailCodeRepository,
        UserRepository $userRepository,
        RandomNumberGeneratorInterface $randomNumberGenerator,
        DateTimeFactoryInterface $dateTimeFactory,
        MailerInterface $mailer
    ) {
        $this->verifyEmailCodeRepository = $verifyEmailCodeRepository;
        $this->randomNumberGenerator = $randomNumberGenerator;
        $this->userRepository = $userRepository;
        $this->dateTimeFactory = $dateTimeFactory;
        $this->mailer = $mailer;
    }

    public function whenUserWasCreated(UserWasCreated $event): void
    {
        $user = $this->userRepository->find($event->id);

        if (null === $user) {
            return;
        }

        $randomNumber = $this->randomNumberGenerator->generateAsString(6);
        $verifyCodeEntry = new VerifyEmailCode(
            $randomNumber->toString(),
            $user,
            $this->dateTimeFactory->now()
        );

        $this->verifyEmailCodeRepository->add($verifyCodeEntry);

        $email = new TemplatedEmail();

        $email
            ->to(new Address($event->email, $event->name))
            ->subject('Confirm an email on your fresh-new account!')
            ->htmlTemplate('emails/confirm_email.html.twig')
            ->context(['name' => $event->name, 'code' => $randomNumber->toString()])
        ;

        $this->mailer->send($email);
    }
}
