<?php

namespace App\Service;

use App\Entity\FDoc;
use App\Entity\User;
use App\Helper\Lang;
use App\Helper\EntityField;
use App\Entity\FDocTemplate;
use App\DTO\FDocContractDTO;
use App\Entity\FDocContract;
use App\Response\IdResponse;
use App\Service\FDoc\FDocApi;
use App\Form\FDocContractType;
use App\Response\BaseResponse;
use App\Response\FormResponse;
use App\Response\ListResponse;
use App\Entity\FDocClientField;
use App\Service\FDoc\FDocClient;
use App\Service\FDoc\Model\Client;
use App\Entity\FDocContractStatus;
use Doctrine\ORM\EntityRepository;
use App\Service\FDoc\Model\Package;
use App\Exception\NotFoundException;
use App\Mapper\FDocClientFieldMapper;
use App\Response\FormContractResponse;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\FDoc\Mapper\ClientMapper;
use App\Service\FDoc\Mapper\PackageMapper;
use App\Service\FDoc\Endpoints\AccessToken;
use App\Service\FDoc\Mapper\DocumentMapper;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class FDocContractService extends BaseService
{
    private EntityRepository $fDocContractRep;
    private EntityRepository $fDocContractStatusRep;

    public function __construct(
        private PdfService $pdfService,
        private EntityField $entityField,
        private EntityManagerInterface $em,
        private DaDataService $daDataService,
        private YandexS3Service $yandexS3Service,
        private FormFactoryInterface $formFactory,
        private UrlGeneratorInterface $urlGenerator,
    )
    {
        $this->fDocContractRep = $em->getRepository(FDocContract::class);
        $this->fDocContractStatusRep = $em->getRepository(FDocContractStatus::class);
    }

    /**
     * Список документов
     *
     * @param Request $request
     * @param UserInterface|User $user
     * @return ListResponse
     */
    public function list(Request $request, UserInterface|User $user): ListResponse
    {
        $conditions = $listItems = $columns = [];

        if (!$user->isAdmin()) $conditions['responsibleEmployee'] = $user;

        list($items, $total) = $this->getDefaultCriteria($request, $this->fDocContractRep, $conditions);

        foreach ($items as $contract) {

            $client = $contract->getClient();
            $status = $contract->getStatus()->getName();
            $responsibleEmployee = $contract->getResponsibleEmployee()->getEmail();
            $fullName = $client->getMiddleName() . ' ' . $client->getFirstName() . ' ' . $client->getLastName();

            $listItems[] = [
                'id' => $contract->getId(),
                'contractNumber' => $contract->getContractNumber(),
                'fullName' => $fullName,
                'responsibleEmployee' => $responsibleEmployee,
                'status' => $status,
                'edit' => $this->urlGenerator->generate('api_fdoc_contract_edit', ['id' => $contract->getId()])
            ];
        }

        $columns = [
            ['key' => 'id', 'label' => 'ID', 'width' => '100'],
            ['key' => 'contractNumber', 'label' => Lang::trans('ContractNumber')],
            ['key' => 'fullName', 'label' => Lang::trans('Client')],
            ['key' => 'responsibleEmployee', 'label' => Lang::trans('ResponsibleEmployee')],
            ['key' => 'status', 'label' => Lang::trans('Status')],
            ['key' => 'edit', 'label' => Lang::trans('Edit'), 'width' => '50'],
        ];

        return new ListResponse(
            true,
            '',
            $columns,
            $listItems,
            Lang::trans('FDoc contract list'),
            $total
        );
    }

    /**
     * Создать или обновить документ
     *
     * @param FDocContractDTO $request
     * @param UserInterface|User $user
     * @param FDocContract|null $fDocContract
     * @return IdResponse
     */
    public function editOrCreate(
        FDocContractDTO $request,
        UserInterface|User $user,
        ?FDocContract $fDocContract
    ): IdResponse
    {
        try {
            $fDocContractDTO = $request->getFDocContract();
            $message = Lang::trans('Data saved successfully');
            $template = $this->em->getRepository(FDocTemplate::class)->find($fDocContractDTO->getTemplate());
            $clientDTO = $fDocContractDTO->getClient();

            if (!$fDocContract) {
                $fDocContract = new FDocContract();
                $client = new FDocClientField();

                $fDocContract
                    ->setContractNumber(date('YmdHis'))
                    ->setResponsibleEmployee($user)
                    ->setStatus($this->fDocContractStatusRep->find(2));

            } else {
                $client = $fDocContract->getClient();
            }

            FDocClientFieldMapper::map($client, $clientDTO);

            $fDocContract
                ->setTemplate($template)
                ->setClient($client);

            $this->em->persist($fDocContract);
            $this->em->flush();

            $status = true;
        } catch (\Exception $e){

            $status = false;
            $message = Lang::trans('Failed to save');
        }

        return new IdResponse(
            $fDocContract->getId(),
            $status,
            $message
        );
    }

    /**
     * Получить поля формы
     *
     * @param FDocContract|null $fDocContract
     * @return FormResponse
     */
    public function getForm(?FDocContract $fDocContract): FormResponse
    {
        $success = true;
        $pdfUrls = [];
        $message = $rejectUrl = $sendUrl = $pdfLink = '';
        $title = Lang::trans('Create contract');
        $actionUrl = $this->urlGenerator->generate('api_fdoc_contract_create');

        if (!$fDocContract) {
            $fDocContract = new FDocContract();
        } else {

            $id = $fDocContract->getId();
            $title = Lang::trans('Edit contract');
            $actionUrl = $this->urlGenerator->generate('api_fdoc_contract_edit', ['id' => $id]);

            switch ($fDocContract->getStatus()->getId()) {
                case 1:
                case 2:
                case 3:
                case 4:
                    $sendUrl = $this->urlGenerator->generate('api_fdoc_contract_send', ['id' => $id]);
                    $pdfUrls = $this->getPdfUrls($fDocContract);
                    break;
                case 5:
                    $pdfLink = $this->urlGenerator->generate('api_fdoc_contract_download_zip', ['id' => $id]);
                    break;
                default:
                    break;
            }
        }

        $form = $this->formFactory->create(FDocContractType::class, $fDocContract);
        $fields = $this->getFormFields($form);

        return new FormContractResponse(
            $success,
            $message,
            $fields,
            $title,
            $actionUrl,
            $sendUrl,
            $pdfUrls,
            $pdfLink
        );
    }

    /**
     * Отправить пакет документов
     *
     * @param FDocContract $fDocContract
     * @return BaseResponse
     */
    public function sendDocument(FDocContract $fDocContract): BaseResponse
    {
        if(!$fDocContract) throw new NotFoundException();

        $fDoc = $this->auth($fDocContract);
        $response = [];
        $success = false;

        if ($fDoc && $accessToken = $fDoc->getAccessToken()) {
            $fDocTemplate = $fDocContract->getTemplate();
            $fDocTemplates = array_merge([$fDocTemplate], $fDocTemplate->getChildren()->toArray());

            $client = ClientMapper::map($fDocContract->getClient(), new Client());
            $documents = DocumentMapper::mapDocuments($fDocTemplates, $fDocContract, [$this, 'getPdfTemplateBase64']);
            $package = PackageMapper::map($fDocContract, new Package());

            if ($documents->getAll()->count() !== 0) {

                $response = FDocApi::sendDocuments(
                    $accessToken,
                    $client,
                    $documents,
                    $package,
                    $fDoc->getApp()
                );
            }
        }

        if (isset($response['url'])) {

            $status = $this->fDocContractStatusRep->find(3);

            $fDocContract->setStatus($status);

            $this->em->persist($fDocContract);
            $this->em->flush();

            $success = true;
        }

        $message = $success ? Lang::trans('Data saved successfully') : Lang::trans('Failed to save data');

        return new BaseResponse($success, $message);

    }

    /**
     * Получить токен пользователя
     *
     * @param FDocContract $fDocContract
     * @return FDoc|null
     */
    public function auth(FDocContract $fDocContract): ?FDoc
    {
        $fDoc = $fDocContract->getResponsibleEmployee()->getFDoc();

        if (!$fDoc || !$corpId = $fDoc->getCorpId()) return null;

        $app = $fDoc->getApp();
        $apiKey = $fDoc->getApiKey();
        $exp = $refreshToken = $accessToken = null;
        $grantType = FDocClient::GRANT_TYPE_PASSWORD;

        $grant = $this->getGrant($fDoc->getLogin(), $fDoc->getPassword());

        $response = FDocApi::accessToken($apiKey, $app, $grant, $grantType, $corpId);

        if (isset($response['refreshToken'])) {

            try {

                $refreshToken = $response['refreshToken']['value'];
                $expString = preg_replace('/\.\d+Z$/', 'Z', $response['refreshToken']['exp']);
                $exp = new \DateTime($expString, new \DateTimeZone('UTC'));

            } catch (\Exception $e) {
                FDocApi::logError('Error request refreshToken', [
                    'endpoint' => AccessToken::getEndPoint(),
                    'class' => __CLASS__,
                    'line' => $e->getLine(),
                    'message' => $e->getMessage(),
                ]);
            }
        }

        if (!isset($response['accessToken'])) {
            return null;
        }

        $accessToken = $token = str_replace('Bearer ', '', $response['accessToken']);

        $fDoc
            ->setAccessToken($accessToken)
            ->setRefreshToken($refreshToken)
            ->setExp($exp);

        $this->em->persist($fDoc);
        $this->em->flush();

        return $fDoc;
    }

    /**
     * Генерирует URL-адреса для PDF документов
     *
     * @param FDocContract $fDocContract
     * @return array
     */
    public function getPdfUrls(FDocContract $fDocContract): array
    {
        $template = $fDocContract->getTemplate();

        $templates = array_merge([$template], $template->getChildren()->toArray());

        return array_map(
            fn($t) => $this->urlGenerator->generate(
                'api_fdoc_contract_generate_pdf',
                ['id' => $fDocContract->getId(), 't' => $t->getId()],
                UrlGeneratorInterface::ABSOLUTE_URL
            ),
            $templates
        );
    }

    /**
     * Обработка данных из FDoc
     *
     * @param Request $request
     * @return bool
     */
    public function setDataWebhooks(Request $request): bool
    {
        $data = $request->getContentType() === 'json' ? $request->toArray() : $request->request->all();

        $packageId = $data['packageId'] ?? null;
        $actionStatus = $data['actionStatus'] ?? null;

        if (!$packageId && !$actionStatus) return false;

        if (!$fDocContract = $this->fDocContractRep->findOneBy(['contractNumber' => $packageId])) return false;

        if ($actionStatus === FDocClient::SIGNED) {
            $status = $this->fDocContractStatusRep->find(5);
            $fileUrl = null;

            if ($link = $this->getLinkZipArchive($fDocContract)) {
                $fileUrl = $this->uploadZipYandexS3($fDocContract, $link);
            }

            if (null === $fileUrl) {
                FDocApi::logError('Error request zip webhooks', [
                    'route' => $this->urlGenerator->generate('fdoc_webhooks', [], UrlGeneratorInterface::ABSOLUTE_URL),
                    'class' => __CLASS__,
                    'line' => __LINE__,
                    'message' => 'Не удалось скачать zip для договора № ' . $fDocContract->getContractNumber(),
                ]);
            }

            $fDocContract
                ->setStatus($status)
                ->setSignedContractLink($fileUrl);

        } else {
            $status = $this->fDocContractStatusRep->find(4);
            $fDocContract->setStatus($status);
        }

        $this->em->persist($fDocContract);
        $this->em->flush();

        return true;
    }

    /**
     * Получить ссылку на архив из FDoc
     *
     * @param FDocContract $fDocContract
     * @return string|null
     */
    public function getLinkZipArchive(FDocContract $fDocContract): ?string
    {
        if (!$fDoc = $this->auth($fDocContract)) return null;

        $accessToken = $fDoc->getAccessToken();

        if (!$token = $this->getArchiveToken($accessToken, $fDocContract->getContractNumber())) {
            return null;
        }
        if (!$guid = $this->getArchiveGuid($accessToken, $token)) {
            return null;
        }

        $archiveZip = FDocApi::getLinkArchiveZip($token, $guid);

        return $archiveZip['link'];
    }

    /**
     * @param FDocContract $fDocContract
     * @param string|null $url
     * @return string|null
     */
    public function uploadZipYandexS3(FDocContract $fDocContract, ?string $url): ?string
    {
        return $this->yandexS3Service->uploadZipFromUrl($url, $fDocContract->getContractNumber());
    }

    /**
     * Получить токен для скачивания zip
     *
     * @param string $accessToken
     * @param string $id
     * @return string|null
     */
    private function getArchiveToken(string $accessToken, string $id): ?string
    {
        $response = FDocApi::getArchiveToken($id, FDocClient::PACKAGE, $accessToken);
        return $response['token'] ?? null;
    }

    /**
     * Получить guid для скачивания zip
     *
     * @param string $token
     * @param string $accessToken
     * @return string|null
     */
    private function getArchiveGuid(string $accessToken, string $token): ?string
    {
        $response = FDocApi::getArchiveGuid($token, $accessToken);

        $status = $response['result']['status'] ?? null;
        $dataStatus = $response['data']['status'] ?? null;

        if ($status === FDocClient::OK && $dataStatus === FDocClient::SUCCESS) {
            return $response['data']['packageArchives'][0]['guid'] ?? null;
        }

        return null;
    }

    /**
     * @param Request $request
     * @param FDocContract $fDocContract
     * @return Response
     */
    public function getPdfTemplate(Request $request, FDocContract $fDocContract): Response
    {
        $fDocTemplateRep = $this->em->getRepository(FDocTemplate::class);
        $fDocTemplate = $fDocTemplateRep->find($request->get('t'));

        if (!$fDocContract || !$fDocTemplate) {
            return new Response('', Response::HTTP_OK);
        }

        $html = $this->renderPdfTemplate($fDocContract, $fDocTemplate);

        return $this->pdfService->generatePdfContent($html);
    }

    /**
     * @param FDocContract $fDocContract
     * @param FDocTemplate $fDocTemplate
     * @return string
     */
    public function renderPdfTemplate(FDocContract $fDocContract, FDocTemplate $fDocTemplate): string
    {
        $title = $fDocTemplate->getName() . ' №' . $fDocContract->getContractNumber();

        $contract = $this->entityField->entityToArray($fDocContract);
        $client = $this->entityField->entityToArray($fDocContract->getClient());
        $fDoc = $this->entityField->entityToArray($fDocContract->getResponsibleEmployee()->getFDoc());

        $data = array_merge($contract, $client);
        $data = array_merge($data, $fDoc);

        $template = $fDocTemplate->getTemplate();
        foreach ($data as $key => $value) {
            $search = '__' . $key . '__';
            $template = str_replace($search, $value, $template);
        }

        return $html = $this->pdfService->getHtml($template, $title);
    }

    /**
     * @param FDocContract $fDocContract
     * @param FDocTemplate $fDocTemplate
     * @return string
     */
    public function getPdfTemplateBase64(FDocContract $fDocContract, FDocTemplate $fDocTemplate): string
    {
        $html = $this->renderPdfTemplate($fDocContract, $fDocTemplate);

        return $this->pdfService->generateBase64Pdf($html);
    }

    /**
     * @param string $fileName
     * @return Response
     */
    public function getObject(string $fileName): Response
    {
        return $this->yandexS3Service->downloadObject($fileName);
    }

    /**
     * Получение адреса по кадастру
     *
     * @param Request $request
     * @return array
     */
    public function getAddressByCadastr(Request $request): array
    {
        $address = $this->daDataService->getAddressByCadastr($request->query->get('cadastr'));

        return [
            'status' => (bool)$address,
            'address' => $address
        ];
    }

}