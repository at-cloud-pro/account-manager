<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\Security;

use App\Common\Domain\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\Common\Domain\Service\CallbackHandler\Exception\CallbackParamsNotFoundException;
use App\Common\Domain\Service\CallbackHandler\Exception\CallbackServiceNotRecognizedException;
use App\User\UI\Form\LoginForm\LoginFormData;
use App\User\UI\Form\LoginForm\LoginFormType;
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

        $emptyForm = new LoginFormData($authenticationUtils->getLastUsername());
        $form = $this->createForm(LoginFormType::class, $emptyForm);

        $serviceName = $this->callbackSessionStore->getService()?->getFriendlyName();

        $error = $authenticationUtils->getLastAuthenticationError();

        return $this->render('pages/security/sign_in_form.html.twig', [
            'form' => $form->createView(),
            'error' => $error,
            'service_name' => $serviceName,
        ]);
    }
}
