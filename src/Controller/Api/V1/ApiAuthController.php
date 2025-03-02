<?php

namespace App\Controller\Api\V1;

use App\DTO\LoginDTO;
use App\Service\AuthService;
use OpenApi\Annotations as OA;
use App\Response\FormResponse;
use App\Response\ErrorResponse;
use App\Response\LoginResponse;
use Nelmio\ApiDocBundle\Annotation\Model;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

/**
 * @OA\Tag(name="Логин")
 */
class ApiAuthController extends AbstractController
{
    public function __construct(private AuthService $authService)
    {
    }

    /**
     * @Route("/api/v1/login/form", name="api_v1_login_form", methods={"GET"})
     * @OA\Get(description="Получить форму")
     *
     * @OA\Response(
     *     response=200,
     *     description="Получить поля формы",
     *     @Model(type=FormResponse::class)
     * )
     *
     * @return JsonResponse
     */
    public function getForm(): JsonResponse
    {
        return $this->json($this->authService->getForm());
    }

    /**
     * @Route("/api/v1/login", name="api_v1_login", methods={"POST"})
     * @OA\Get(description="Авторизовать пользователя")
     *
     * @OA\Response(
     *     response=200,
     *     description="Пользователь успешно авторизован",
     *     @Model(type=LoginResponse::class)
     * )
     *
     * @OA\Response(
     *     response=400,
     *     description="Неверные данные",
     *     @Model(type=ErrorResponse::class)
     * )
     *
     * @OA\RequestBody(
     *      @Model(type=LoginDTO::class)
     * )
     *
     * @param LoginDTO $request
     * @return JsonResponse
     */
    public function login(LoginDTO $request): JsonResponse
    {
        $data = $this->authService->login($request);
        return $this->json($data);
    }

    /**
     * @Route("/api/v1/logout", name="api_logout", methods={"POST"})
     */
    public function logout(): JsonResponse
    {
        return new JsonResponse(['status' => true, 'message' => 'Logged out successfully']);
    }
}




