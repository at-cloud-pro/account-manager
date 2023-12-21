<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Image\TwoFactorAuthorization\Token;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Totp\TotpAuthenticatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RenderQrCodeAction extends AbstractController
{
    public function __construct(private readonly TotpAuthenticatorInterface $totpAuthenticator) {}

    #[Route(
        '/account/{account}/qr.png',
        name: 'image.account.2fa-qr-code',
        methods: ['GET']
    )]
    public function __invoke(User $account): Response
    {
        $qrCodeContent = $this->totpAuthenticator->getQRContent($account);

        $result = Builder::create()
            ->writer(new PngWriter())
            ->writerOptions([])
            ->data($qrCodeContent)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(ErrorCorrectionLevel::High)
            ->size(400)
            ->margin(0)
            ->roundBlockSizeMode(RoundBlockSizeMode::Margin)
            ->build()
        ;

        return new Response($result->getString(), 200, ['Content-Type' => 'image/png']);
    }
}
