<?php


namespace App\Service;


use App\Entity\FDoc;
use App\Entity\User;
use App\Form\LoginFormType;
use App\Form\RegistrationType;
use App\Helper\Lang;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class AuthService extends BaseService
{
    private EntityRepository $userRep;

    public function __construct(
        private EntityManagerInterface $em,
        private FormFactoryInterface $formFactory,
        private UrlGeneratorInterface $urlGenerator,
        private UserPasswordEncoderInterface $passwordEncoder
    )
    {
        $this->userRep = $em->getRepository(User::class);
    }

    /**
     * @param Request $request
     * @return array
     */
    public function login(Request $request)
    {
        $data = $request->request->all();
        $email = $data['login']['email'] ?? '';
        $password = $data['login']['password'] ?? '';

        $user = new User();
        $success = true;
        $message = $token = '';
        $isAdmin = false;

        if (!empty($email) && !empty($password)) {

            $user = $this->userRep->findOneBy(['email' => $email]);

            if (!$user || !$this->passwordEncoder->isPasswordValid($user, $password)) {
                $success = false;
                $message = Lang::trans('Invalid credentials');
            } else {
                try {
                    $token = bin2hex(random_bytes(32));
                    $user->setApiToken($token);
                    $this->em->persist($user);
                    $this->em->flush();

                    $success = true;
                    $message = Lang::trans('Welcome');
                    $isAdmin = $user->isAdmin();

                } catch (\Exception $e) {
                    $success = false;
                    $message = Lang::trans('Invalid credentials');
                }
            }
        }

        $form = $this->formFactory->create(LoginFormType::class, $user);

        return [
            'title' => Lang::trans('Login'),
            'status' => $success,
            'message' => $message,
            'fields' => $this->getFormFields($form),
            '_token' => $token,
            'isAdmin' => $isAdmin,
            'actionUrl' => $this->urlGenerator->generate('api_v1_login')
        ];
    }

//    /**
//     * @param Request $request
//     * @return array
//     * @throws \Exception
//     */
//    public function register(Request $request): array
//    {
//        $success = true;
//        $message = '';
//        $token = '';
//        $user = new User();
//
//        $form = $this->formFactory->create(RegistrationType::class, $user);
//        $form->handleRequest($request);
//
//        if ($form->isSubmitted() && $form->isValid()) {
//            $registration = $request->get('registration');
//            $token = bin2hex(random_bytes(32));
//
//            $user
//                ->setEmail($registration['email'])
//                ->setPassword($this->passwordEncoder->encodePassword($user, $registration['password']))
//                ->setApiToken($token);
//
//            $this->em->persist($user);
//            $this->em->flush();
//
//            $message = Lang::trans('Welcome');
//
//        } else if ($form->isSubmitted() && !$form->isValid()) {
//            $success = false;
//            $message = Lang::trans('Failed to save data');
//        }
//
//        return [
//            'title' => Lang::trans('Register'),
//            'status' => $success,
//            'message' => $message,
//            'fields' => $this->getFormFields($form),
//            '_token' => $token,
//            'isAdmin' => $user->isAdmin(),
//            'actionUrl' => $this->urlGenerator->generate('api_v1_register')
//        ];
//    }
}