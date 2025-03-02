<?php

namespace App\Controller\Api\V1;

use App\DTO\FDocTemplateDTO;
use App\Entity\FDocTemplate;
use App\Response\IdResponse;
use OpenApi\Annotations as OA;
use App\Response\ListResponse;
use App\Response\FormResponse;
use App\Response\ErrorResponse;
use App\Service\FDocTemplateService;
use Nelmio\ApiDocBundle\Annotation\Model;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

/**
 * @OA\Tag(name="Шаблоны pdf для документов")
 */
class ApiFDocTemplateController extends AbstractController
{
    public function __construct(
        private FDocTemplateService $fDocTemplateService
    )
    {
    }

    /**
     * @Route(path="/api/v1/admin/fdoc/template/list", name="api/fdoc_template_list", methods={"GET"})
     * @OA\Get(description="Получить список шаблонов")
     *
     * @OA\Parameter(
     *    name="page",
     *    in="query",
     *    description="Номер страницы",
     *    required=false,
     *    @OA\Schema(type="integer", default=1)
     * )
     *
     * @OA\Parameter(
     *    name="limit",
     *    in="query",
     *    description="Количество элементов на странице",
     *    required=false,
     *    @OA\Schema(type="integer", default=10)
     * )
     *
     * @OA\Response(
     *    response=200,
     *    description="Список колонок и данных таблицы",
     *    @Model(type=ListResponse::class)
     * )
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $data = $this->fDocTemplateService->list($request);
        return $this->json($data);
    }

    /**
     * @Route("/api/v1/admin/fdoc/template/create/form", name="api_fdoc_create_get", methods={"GET"})
     * @Route("/api/v1/admin/fdoc/template/edit/{id}/form", name="api_fdoc_edit_get", methods={"GET"})
     * @OA\Get(description="Получить форму")
     *
     * @OA\Response(
     *     response=200,
     *     description="Получить поля формы",
     *     @Model(type=FormResponse::class)
     * )
     *
     * @param FDocTemplate|null $fDocTemplate
     * @return JsonResponse
     */
    public function getForm(?FDocTemplate $fDocTemplate): JsonResponse
    {
        return $this->json($this->fDocTemplateService->getForm($fDocTemplate));
    }

    /**
     * @Route("/api/v1/admin/fdoc/template/create", name="api_fdoc_template_create", methods={"POST"})
     * @Route("/api/v1/admin/fdoc/template/edit/{id}", name="api_fdoc_template_edit", methods={"POST"})
     * @OA\Post(description="Создать или редактировать шаблон fDoc")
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
     *      @Model(type=FDocTemplateDTO::class)
     * )
     *
     *
     * @param FDocTemplateDTO $request
     * @param FDocTemplate|null $fDocTemplate
     * @return JsonResponse
     */
    public function editOrCreate(FDocTemplateDTO $request, ?FDocTemplate $fDocTemplate): JsonResponse
    {
        $data = $this->fDocTemplateService->editOrCreate($request, $fDocTemplate);
        return $this->json($data);
    }

}
