<?php

namespace App\Service;

use App\DTO\FDocDTO;
use App\Entity\FDoc;
use App\Entity\User;
use App\Helper\Lang;
use App\Form\FDocType;
use App\Response\FormResponse;
use App\Response\IdResponse;
use App\Response\ListResponse;
use App\Service\FDoc\FDocApi;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class FDocService extends BaseService
{
    private EntityRepository $fDocRep;

    public function __construct(
        private EntityManagerInterface $em,
        private FormFactoryInterface $formFactory,
        private UrlGeneratorInterface $urlGenerator,
    )
    {
        $this->fDocRep = $em->getRepository(FDoc::class);
    }

    /**
     * Список документов
     *
     * @param Request $request
     * @return ListResponse
     */
    public function list(Request $request): ListResponse
    {
        list($items, $total) = $this->getDefaultCriteria($request, $this->fDocRep);

        $listItems = $columns = [];
        foreach ($items as $fDoc) {
            $listItems[] = [
                'id' => $fDoc->getId(),
                'login' => $fDoc->getLogin(),
                'app' => $fDoc->getApp(),
                'edit' => $this->urlGenerator->generate('api_fdoc_edit', ['id' => $fDoc->getId()])
            ];
        }

        $columns = [
            ['key' => 'id', 'label' => 'ID', 'width' => '5-'],
            ['key' => 'login', 'label' => Lang::trans('Login')],
            ['key' => 'app', 'label' => Lang::trans('App')],
            ['key' => 'edit', 'label' => Lang::trans('Edit'), 'width' => '50'],
        ];

        return new ListResponse(
            true,
            '',
            $columns,
            $listItems,
            Lang::trans('FDoc user list'),
            $total
        );
    }

    /**
     * Создание обновление пользователя FDoc
     *
     * @param $request
     * @param FDoc|null $fDoc
     * @return IdResponse
     */
    public function editOrCreate(FDocDTO $request, ?FDoc $fDoc): IdResponse
    {
        if (!$fDoc) $fDoc = new FDoc();

        $success = true;
        $requestFDoc = $request->getFDoc();
        $message = Lang::trans('Data saved successfully');
        $user = $this->em->getRepository(User::class)->find($requestFDoc->getUser());

        try {
            $fDoc
                ->setUser($user)
                ->setLogin($requestFDoc->getLogin())
                ->setPassword($requestFDoc->getPassword())
                ->setApiKey($requestFDoc->getApiKey())
                ->setApp($requestFDoc->getApp())
                ->setBankBic($requestFDoc->getBankBic())
                ->setBankCorrespondentAccount($requestFDoc->getBankCorrespondentAccount())
                ->setBankSettlementAccount($requestFDoc->getBankSettlementAccount())
                ->setAddress($requestFDoc->getAddress())
                ->setIsRemoved($requestFDoc->getIsRemoved());

            // Authenticate Employee
//            if ($fDoc->getCorpId() === null) {
//                if ($corpId = $this->getCorpId($fDoc)) {
//                    $fDoc->setCorpId($corpId);
//                } else {
//                    $success = false;
//                    $message = Lang::trans('Failed to get corporate ID');
//                }
//            }

            $this->em->persist($fDoc);
            $this->em->flush();

        } catch (\Exception $e) {
            $success = false;
            $message = Lang::trans('Failed to save data');
        }

        return new IdResponse(
            $fDoc->getId(),
            $success,
            $message,
        );
    }

    /**
     * Получить поля формы
     *
     * @param FDoc|null $fDoc
     * @return FormResponse
     */
    public function getForm(?FDoc $fDoc): FormResponse
    {
        $success = true;
        $message = '';

        if (!$fDoc) {
            $fDoc = new FDoc();
            $title = Lang::trans('Create FDoc user');
            $actionUrl = $this->urlGenerator->generate('api_fdoc_create');
        } else {
            $title = Lang::trans('Edit FDoc user');
            $actionUrl = $this->urlGenerator->generate('api_fdoc_edit', ['id' => $fDoc->getId()]);
        }

        $form = $this->formFactory->create(FDocType::class, $fDoc);
        $fields = $this->getFormFields($form);

        return new FormResponse($success, $message, $fields, $title, $actionUrl);
    }

    /**
     * Получить corpId
     *
     * @param FDoc $fDoc
     * @return string|null
     */
    public function getCorpId(FDoc $fDoc): ?string
    {
        $grant = $this->getGrant($fDoc->getLogin(), $fDoc->getPassword());
        $response = FDocApi::verifyApiKey($fDoc->getApiKey(), $fDoc->getApp(), $grant);
        return $response['corpId'] ?? null;
    }

    /**
     * @return string|null
     */
    public function setWebhooks(): ?string
    {
        $fDocRep = $this->em->getRepository(FDoc::class);

        $firstFDoc = $fDocRep->findOneBy([]);
        $grant = $this->getGrant($firstFDoc->getLogin(), $firstFDoc->getPassword());
        $url = $this->urlGenerator->generate('api_fdoc_contract_webhooks', [], UrlGeneratorInterface::ABSOLUTE_URL);

        $res = FDocApi::setWebhooks(
            $firstFDoc->getApiKey(),
            $url,
            $firstFDoc->getApp(),
            $grant
        );

        return $res['message'] ?? 'Что-то пошло не так!';
    }
}