<?php

namespace App\Controller\Api\V1;

use App\Service\AuthService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ApiAuthController extends AbstractController
{
    public function __construct(private AuthService $authService)
    {
    }

    /**
     * @Route("/api/v1/login", name="api_v1_login", methods={"GET", "POST"})
     * @param Request $request
     */
    public function login(Request $request): JsonResponse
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




