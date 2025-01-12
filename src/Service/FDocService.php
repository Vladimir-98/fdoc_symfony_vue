<?php

namespace App\Service;

use App\Entity\FDoc;
use App\Helper\Lang;
use App\Form\FDocType;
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
     * @return array
     */
    public function list(Request $request): array
    {
        list($items, $total) = $this->getDefaultCriteria($request, $this->fDocRep);

        $data['total'] = $total;
        $data['title'] = Lang::trans('FDoc user list');

        foreach ($items as $fDoc) {
            $data['items'][] = [
                'id' => $fDoc->getId(),
                'login' => $fDoc->getLogin(),
                'app' => $fDoc->getApp(),
                'edit' => $this->urlGenerator->generate('api_fdoc_edit', ['id' => $fDoc->getId()])
            ];
        }

        $data['columns'] = [
            ['key' => 'id', 'label' => 'ID', 'width' => '5-'],
            ['key' => 'login', 'label' => Lang::trans('Login')],
            ['key' => 'app', 'label' => Lang::trans('App')],
            ['key' => 'edit', 'label' => Lang::trans('Edit'), 'width' => '50'],
        ];

        return $data;
    }

    /**
     * Создание обновление пользователя FDoc
     *
     * @param $request
     * @param FDoc|null $fDoc
     * @return array
     */
    public function editOrCreate($request, ?FDoc $fDoc): array
    {
        $success = true;
        $message = '';

        if (!$fDoc) $fDoc = new FDoc();
        $form = $this->formFactory->create(FDocType::class, $fDoc);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Authenticate Employee
            if ($fDoc->getCorpId() === null) {
                if ($corpId = $this->getCorpId($fDoc)) {
                    $fDoc->setCorpId($corpId);
                } else {
                    $success = false;
                    $message = Lang::trans('Failed to get corporate ID');
                }
            }

            try {

                $this->em->persist($fDoc);
                $this->em->flush();

                if($success){
                    $message = Lang::trans('Data saved successfully');
                }

                $form = $this->formFactory->create(FDocType::class, $fDoc);

            } catch (\Exception $e){
                $success = false;
                $message = Lang::trans('Failed to save data');
            }
        }

        if($form->isSubmitted() && !$form->isValid()){
            $success = false;
            $message = Lang::trans('Failed to save data');
        }

        if (null === $fDoc->getId()) {
            $title = Lang::trans('Create FDoc user');
            $actionUrl = $this->urlGenerator->generate('api_fdoc_create');
        } else{
            $title = Lang::trans('Edit FDoc user');
            $actionUrl = $this->urlGenerator->generate('api_fdoc_edit', ['id' => $fDoc->getId()]);
        }

        return [
            'title' => $title,
            'status' => $success,
            'message' => $message,
            'actionUrl' => $actionUrl,
            'fields' => $this->getFormFields($form)
        ];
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