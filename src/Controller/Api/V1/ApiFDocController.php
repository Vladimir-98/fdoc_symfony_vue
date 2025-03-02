<?php

namespace App\Controller\Api\V1;

use App\Entity\FDoc;
use App\DTO\FDocDTO;
use App\Response\IdResponse;
use App\Service\FDocService;
use OpenApi\Annotations as OA;
use App\Response\ListResponse;
use App\Response\FormResponse;
use App\Response\ErrorResponse;
use Nelmio\ApiDocBundle\Annotation\Model;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

/**
 * @OA\Tag(name="Пользователи FDoc")
 */
class ApiFDocController extends AbstractController
{
    public function __construct(private FDocService $fDocService, private NormalizerInterface $normalizer)
    {
    }

    /**
     * @Route("/api/v1/admin/fdoc/list", name="api_fdoc_list", methods={"GET"})
     * @OA\Get(description="Получить список пользователей")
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
     * @return JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $data = $this->fDocService->list($request);
        return $this->json($data);
    }

    /**
     * @Route("/api/v1/admin/fdoc/create/form", name="api_fdoc_create_get", methods={"GET"})
     * @Route("/api/v1/admin/fdoc/edit/{id}/form", name="api_fdoc_edit_get", methods={"GET"})
     * @OA\Get(description="Получить форму")
     *
     * @OA\Response(
     *     response=200,
     *     description="Получить поля формы",
     *     @Model(type=FormResponse::class)
     * )
     *
     * @param FDoc|null $fDoc
     * @return JsonResponse
     */
    public function getForm(?FDoc $fDoc): JsonResponse
    {
        return $this->json($this->fDocService->getForm($fDoc));
    }

    /**
     * @Route("/api/v1/admin/fdoc/create", name="api_fdoc_create", methods={"POST"})
     * @Route("/api/v1/admin/fdoc/edit/{id}", name="api_fdoc_edit", methods={"POST"})
     * @OA\Post(description="Создать или редактировать пользователя fDoc")
     *
     * @OA\Response(
     *     response=200,
     *     description="Пользователь успешно сохранен",
     *     @Model(type=IdResponse::class)
     * )
     *
     * @OA\Response(
     *     response=400,
     *     description="Проверка не удалась",
     *     @Model(type=ErrorResponse::class)
     * )
     *
     * @OA\RequestBody(
     *      @Model(type=FDocDTO::class)
     * )
     *
     * @param FDocDTO $request
     * @param FDoc|null $fDoc
     * @return JsonResponse
     */
    public function editOrCreate(FDocDTO $request, ?FDoc $fDoc): JsonResponse
    {
        $data = $this->fDocService->editOrCreate($request, $fDoc);
        return $this->json($data);
    }
}

