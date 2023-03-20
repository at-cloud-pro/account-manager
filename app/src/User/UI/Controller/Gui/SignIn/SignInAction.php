<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\SignIn;

use App\Common\Domain\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\Common\Domain\Service\CallbackHandler\Exception\AbstractCallbackHandlerException;
use App\Common\Domain\Service\CallbackHandler\Exception\CallbackParamsNotFoundException;
use App\Common\Domain\Service\CallbackHandler\Exception\CallbackServiceNotRecognizedException;
use App\Common\Domain\Service\CallbackHandler\Exception\ExternalServiceIsDisabledException;
use App\User\UI\Cookie\RememberedUserStore\RememberedUserStoreInterface;
use App\User\UI\Form\LoginForm\SignInFormData;
use App\User\UI\Form\LoginForm\SignInFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class SignInAction extends AbstractController
{
    private readonly CallbackSessionStoreInterface $callbackSessionStore;
    private readonly RememberedUserStoreInterface $rememberedUserStore;

    public function __construct(CallbackSessionStoreInterface $callbackSessionStore, RememberedUserStoreInterface $rememberedUserStore)
    {
        $this->callbackSessionStore = $callbackSessionStore;
        $this->rememberedUserStore = $rememberedUserStore;
    }

    #[Route('/authorize', name: 'app.sign_in', methods: ['GET', 'POST'])]
    public function __invoke(AuthenticationUtils $authenticationUtils, Request $request): Response
    {
        try {
            $this->callbackSessionStore->initWithRequestData($request);
        } catch (AbstractCallbackHandlerException $exception) {
            $this->callbackSessionStore->clearSessionState();

            return $this->redirectToErrorPage($exception->getErrorKey());
        }

        $lastEnteredUsername = $request->query->get('fill_with_email', $authenticationUtils->getLastUsername());
        $emptyForm = new SignInFormData($lastEnteredUsername);
        $form = $this->createForm(SignInFormType::class, $emptyForm);

        $serviceName = $this->callbackSessionStore->getService()?->getFriendlyName();

        $error = $authenticationUtils->getLastAuthenticationError();

        return $this->render('pages/sign_in/sign_in.html.twig', [
            'form' => $form->createView(),
            'error' => $error,
            'service_name' => $serviceName,
            'show_sign_in_form' => $this->shouldShowForm($request),
            'users_from_session' => $this->rememberedUserStore->getRememberedUsersFromRequest($request),
        ]);
    }

    public function shouldShowForm(Request $request): bool
    {
        $showFormForcedInQuery = '1' === $request->query->get('show_sign_in_form', '0');
        $userIsLoggedIn = null !== $this->getUser();
        $rememberedUsers = $this->rememberedUserStore->getRememberedUsersFromRequest($request);

        if ($showFormForcedInQuery) {
            return true;
        }

        if (count($rememberedUsers) > 0 || $userIsLoggedIn) {
            return false;
        }

        return true;
    }

    private function redirectToErrorPage(string $errorKey): RedirectResponse
    {
        return $this->redirectToRoute('app.generic_error_page', ['errorKey' => $errorKey]);
    }
}
