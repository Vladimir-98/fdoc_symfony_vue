<?php

namespace App\Controller\Api\V1;

use App\Entity\FDoc;
use App\Service\FDocService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ApiFDocController extends AbstractController
{

    public function __construct(private FDocService $fDocService, private NormalizerInterface $normalizer)
    {
    }

    /**
     * @param Request $request
     *
     * @Route("/api/v1/admin/fdoc/list", name="api_fdoc_list", methods={"GET"})
     * @return JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $data = $this->fDocService->list($request);
        return $this->json($data);
    }

    /**
     * @Route("/api/v1/admin/fdoc/create", name="api_fdoc_create", methods={"GET", "POST"})
     * @Route("/api/v1/admin/fdoc/edit/{id}", name="api_fdoc_edit", methods={"GET", "POST"})
     * @param Request $request
     * @param FDoc|null $fDoc
     * @return JsonResponse
     */
    public function editOrCreate(Request $request, ?FDoc $fDoc): JsonResponse
    {

        $data = $this->fDocService->editOrCreate($request, $fDoc);
        return $this->json($data);
    }
}
