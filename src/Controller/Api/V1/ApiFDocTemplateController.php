<?php

namespace App\Controller\Api\V1;

use App\Entity\FDocTemplate;
use App\Service\FDocTemplateService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ApiFDocTemplateController extends AbstractController
{
    public function __construct(
        private FDocTemplateService $fDocTemplateService
    )
    {
    }

    /**
     * @Route(path="/api/v1/fdoc/template/list", name="api/fdoc_template_list")
     * @param Request $request
     * @return JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $data = $this->fDocTemplateService->list($request);
        return $this->json($data);
    }

    /**
     * @Route("/api/v1/fdoc/template/create", name="api_fdoc_template_create")
     * @Route("/api/v1/fdoc/template/edit/{id}", name="api_fdoc_template_edit")
     * @param Request $request
     * @param FDocTemplate|null $fDocTemplate
     * @return JsonResponse
     */
    public function editOrCreate(Request $request, ?FDocTemplate $fDocTemplate): JsonResponse
    {
        $data = $this->fDocTemplateService->editOrCreate($request, $fDocTemplate);
        return $this->json($data);
    }

}
