<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\Callback;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ProfileRepository;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AfterServiceLoginAction extends AbstractController
{
    private ProfileRepository $profileRepository;
    private CallbackSessionStoreInterface $callbackSessionStore;
    private JWTTokenManagerInterface $tokenGenerator;

    public function __construct(
        ProfileRepository $repository,
        CallbackSessionStoreInterface $callbackSessionStore,
        JWTTokenManagerInterface $tokenGenerator
    ) {
        $this->profileRepository = $repository;
        $this->callbackSessionStore = $callbackSessionStore;
        $this->tokenGenerator = $tokenGenerator;
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/redirect_to_external_service', name: 'app.callback.redirect_to_external_service')]
    public function __invoke(): RedirectResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        /** @var Service $service */
        $service = $this->callbackSessionStore->getService();

        $profile = $this->profileRepository->findOneBy([
            'user' => $user,
            'service' => $service,
        ]);

        if (null === $profile) {
            return $this->redirectToRoute('app.profile.create');
        }

        $action = $this->callbackSessionStore->getAction();

        $token = $this->tokenGenerator->create($user);
        $urlWithTokenParam = "{$action->getRedirectRoute()}?token={$token}";

        $this->callbackSessionStore->clearSessionState();

        return $this->redirect($urlWithTokenParam);
    }
}
