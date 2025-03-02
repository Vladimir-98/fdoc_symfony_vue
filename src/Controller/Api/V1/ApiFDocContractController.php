<?php

namespace App\Controller\Api\V1;

use App\DTO\FDocContractDTO;
use App\Entity\FDocContract;
use App\Response\IdResponse;
use OpenApi\Annotations as OA;
use App\Response\ListResponse;
use App\Response\BaseResponse;
use App\Service\FDoc\FDocClient;
use App\Response\NotFoundResponse;
use App\Service\FDocContractService;
use App\Response\FormContractResponse;
use Nelmio\ApiDocBundle\Annotation\Model;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\FDocContractStatusRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class ApiFDocContractController extends AbstractController
{
    public function __construct(
        private FDocContractService $fDocContractService,
        private FDocContractStatusRepository $fDocContractStatusRep
    )
    {
    }

    /**
     * @Route("/api/v1/admin/fdoc/contract/list", name="api_fdoc_contract_list", methods={"GET"})
     * @OA\Get(description="Получить список документов")
     * @OA\Tag(name="Документы")
     *
     *  @OA\Parameter(
     *     name="page",
     *     in="query",
     *     description="Номер страницы",
     *     required=false,
     *     @OA\Schema(type="integer", default=1)
     * )
     *
     * @OA\Parameter(
     *     name="limit",
     *     in="query",
     *     description="Количество элементов на странице",
     *     required=false,
     *     @OA\Schema(type="integer", default=10)
     * )
     *
     * @OA\Response(
     *     response=200,
     *     description="Список колонок и данных таблицы",
     *     @Model(type=ListResponse::class)
     * )
     *
     * @param Request $request
     * @return Response
     */
    public function list(Request $request): Response
    {
        return $this->json($this->fDocContractService->list($request, $this->getUser()));
    }

    /**
     * @Route("/api/v1/admin/fdoc/contract/edit/{id}", name="api_fdoc_contract_edit", methods={"POST"})
     * @Route("/api/v1/admin/fdoc/contract/create", name="api_fdoc_contract_create", methods={"POST"})
     * @OA\Tag(name="Документы")
     *
     * @OA\Response(
     *     response=200,
     *     description="Список колонок и данных таблицы",
     *     @Model(type=IdResponse::class)
     * )
     *
     * @OA\RequestBody(
     *      @Model(type=FDocContractDTO::class)
     * )
     *
     * @param FDocContractDTO $request
     * @param FDocContract|null $fDocContract
     * @return Response
     */
    public function editOrCreate(FDocContractDTO $request, ?FDocContract $fDocContract): Response
    {
        $data = $this->fDocContractService->editOrCreate($request, $this->getUser(), $fDocContract);
        return $this->json($data);
    }

    /**
     * @Route("/api/v1/admin/fdoc/contract/edit/{id}/form", name="api_fdoc_contract_edit_form", methods={"GET"})
     * @Route("/api/v1/admin/fdoc/contract/create/form", name="api_fdoc_contract_create_form", methods={"GET"})
     * @OA\Tag(name="Документы")
     *
     * @OA\Response(
     *     response=200,
     *     description="Получить поля формы",
     *     @Model(type=FormContractResponse::class)
     * )
     *
     * @param FDocContract|null $fDocContract
     * @return Response
     */
    public function getForm(?FDocContract $fDocContract = null): Response
    {
        $data = $this->fDocContractService->getForm($fDocContract);
        return $this->json($data);
    }

    /**
     * @Route("/api/v1/admin/fdoc/contract/send/{id}", name="api_fdoc_contract_send", methods={"POST"})
     * @OA\Get(description="Отправка документов на подпись")
     * @OA\Tag(name="Документы")
     *
     * @OA\Response(
     *     response=200,
     *     description="Ответ отправки документа на подпись",
     *     @Model(type=BaseResponse::class)
     * )
     *
     * @OA\Response(
     *     response=404,
     *     description="Объект не найден",
     *     @Model(type=NotFoundResponse::class)
     * )
     *
     * @param FDocContract|null $fDocContract
     * @return JsonResponse
     */
    public function sendContractSignature(?FDocContract $fDocContract): JsonResponse
    {
        $data = $this->fDocContractService->sendDocument($fDocContract);

        return $this->json($data);
    }

    /**
     * @Route("/api/v1/admin/fdoc/contract/get-address-cadastr", name="api_fdoc_contract_get_address_cadastr", methods={"GET"})
     * @OA\Tag(name="Документы")
     *
     * @OA\Parameter(
     *     name="cadastr",
     *     in="query",
     *     description="Получить адрес по кадастру",
     *     @OA\Schema(type="string", default="23:43:0205055:123")
     * )
     *
     * @OA\Response(
     *     response=200,
     *     description="Ответ с адресом",
     *     @OA\JsonContent(
     *         type="object",
     *         @OA\Property(property="status", type="boolean", example=true),
     *         @OA\Property(property="address", type="string", example="г. Москва, ул. Ленина, д. 10")
     *     )
     * )
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getAddressCadastr(Request $request): JsonResponse
    {
        $data = $this->fDocContractService->getAddressByCadastr($request);
        return $this->json($data);
    }

    /**
     * @Route("/api/v1/admin/fdoc/contract/download-zip/{id}", name="api_fdoc_contract_download_zip", methods={"GET"})
     *
     * @param FDocContract|null $fDocContract
     * @return Response
     */
    public function downloadFile(?FDocContract $fDocContract): Response
    {
        if (!$fDocContract) return new Response();

        return $this->fDocContractService->getObject($fDocContract->getSignedContractLink());
    }

    /**
     * @Route("/api/v1/admin/fdoc/contract/generate-pdf/{id}", name="api_fdoc_contract_generate_pdf", methods={"GET"})
     *
     *
     * @param Request $request
     * @param FDocContract|null $fDocContract
     * @return Response
     */
    public function generatePdf(Request $request, ?FDocContract $fDocContract): Response
    {
        return $this->fDocContractService->getPdfTemplate($request, $fDocContract);
    }

    /**
     * @Route("/api/v1/admin/fdoc/contract/webhooks", name="api_fdoc_contract_webhooks", methods={"POST"})
     * @param Request $request
     * @return JsonResponse
     */
    public function fDocWebhooks(Request $request): JsonResponse
    {
//        $clientIp = $request->getClientIp();
//        $isBannedIp = $this->bannedIpService->isIpAllowed($clientIp);
//
//        if (!$isBannedIp) {
//            throw new AccessDeniedHttpException('Access Denied');
//        }

        $this->fDocContractService->setDataWebhooks($request);

        return $this->json(['status' => FDocClient::OK]);
    }

}
