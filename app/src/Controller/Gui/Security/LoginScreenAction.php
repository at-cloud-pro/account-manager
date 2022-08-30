<?php

declare(strict_types=1);

namespace App\Controller\Gui\Security;

use App\Service\Callback\CallbackSessionStoreInterface;
use App\Service\Callback\Exception\CallbackParamsNotFoundException;
use App\Service\Callback\Exception\CallbackServiceNotRecognizedException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class LoginScreenAction extends AbstractController
{
    private CallbackSessionStoreInterface $callbackSessionStore;

    public function __construct(CallbackSessionStoreInterface $callbackSessionStore)
    {
        $this->callbackSessionStore = $callbackSessionStore;
    }

    #[Route('/authorize', name: 'app_login', methods: ['GET', 'POST'])]
    public function __invoke(AuthenticationUtils $authenticationUtils, Request $request): Response
    {
        try {
            $this->callbackSessionStore->initWithRequestData($request);
        } catch (CallbackServiceNotRecognizedException) {
            $this->callbackSessionStore->clearSessionState();

            return $this->redirectToRoute('app_error', ['errorKey' => 'service-not-recognized']);
        } catch (CallbackParamsNotFoundException) {
            $this->callbackSessionStore->clearSessionState();

            return $this->redirectToRoute('app_error', ['errorKey' => 'no-callback-params']);
        }

        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('/login/sign_in_form.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
            'callback_host' => $callbackHost,
        ]);
    }
}
