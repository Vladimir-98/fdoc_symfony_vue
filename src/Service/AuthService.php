<?php

namespace App\Service;

use App\Entity\User;
use App\Helper\Lang;
use App\DTO\LoginDTO;
use App\Form\LoginFormType;
use App\Mapper\FormMapper;
use App\Response\Form\FormField;
use App\Response\FormResponse;
use App\Response\LoginResponse;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormFactoryInterface;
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
     * @param LoginDTO $request
     * @return LoginResponse
     */
    public function login(LoginDTO $request): LoginResponse
    {
        $status = true;
        $message = Lang::trans('Welcome');
        $token = '';

        $user = $this->userRep->findOneBy(['email' => $request->getLogin()->getEmail()]);

        try {

            $token = bin2hex(random_bytes(32));
            $user->setApiToken($token);
            $this->em->persist($user);
            $this->em->flush();

        } catch (\Exception $e) {
            $status = false;
            $message = Lang::trans('Invalid credentials');
        }

        return new LoginResponse(
            $token,
            $user->isAdmin(),
            $user->getId(),
            $status,
            $message
        );
    }

    /**
     * @return FormResponse
     */
    public function getForm(): FormResponse
    {
        $form = $this->formFactory->create(LoginFormType::class, new User());
        $fields = FormMapper::map($this->getFormFields($form));
        return new FormResponse(true, '', $fields, Lang::trans('Login'), '');
    }

}