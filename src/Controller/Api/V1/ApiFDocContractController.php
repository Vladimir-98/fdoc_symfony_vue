<?php

namespace App\Controller\Api\V1;

use App\Entity\FDocContract;
use App\Service\DaDataService;
use App\Service\FDoc\FDocClient;
use App\Service\FDocContractService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\FDocContractStatusRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

/**
 * Class ApiFDocContractController
 * @package App\Controller\Api\V1
 */
class ApiFDocContractController extends AbstractController
{
    public function __construct(
        private FDocContractService $fDocContractService,
        private FDocContractStatusRepository $fDocContractStatusRep
    )
    {
    }

    /**
     * @Route("/api/v1/fdoc/contract/list", name="api_fdoc_contract_list", methods={"GET"})
     * @param Request $request
     * @return Response
     */
    public function list(Request $request): Response
    {
        return $this->json($this->fDocContractService->list($request, $this->getUser()));
    }

    /**
     * @Route("/api/v1/fdoc/contract/edit/{id}", name="api_fdoc_contract_edit", methods={"GET", "POST"})
     * @Route("/api/v1/fdoc/contract/create", name="api_fdoc_contract_create", methods={"GET", "POST"})
     * @param Request $request
     * @param FDocContract|null $fDocContract
     * @return Response
     */
    public function editOrCreate(Request $request, ?FDocContract $fDocContract = null): Response
    {
        $data = $this->fDocContractService->editOrCreate($request, $this->getUser(), $fDocContract);
        return $this->json($data);
    }

    /**
     * @Route("/api/v1/fdoc/contract/send/{id}", name="api_fdoc_contract_send", methods={"POST"})
     * @param FDocContract|null $fDocContract
     * @return JsonResponse
     */
    public function sendContractSignature(?FDocContract $fDocContract): JsonResponse
    {
        $data = $this->fDocContractService->sendDocument($fDocContract);

        return $this->json($data);
    }

    /**
     * @Route("/api/v1/fdoc/contract/webhooks", name="api_fdoc_contract_webhooks", methods={"POST"})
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

    /**
     * @Route("/api/v1/fdoc/contract/generate-pdf/{id}", name="api_fdoc_contract_generate_pdf", methods={"GET"})
     * @param Request $request
     * @param FDocContract|null $fDocContract
     * @return Response
     */
    public function generatePdf(Request $request, ?FDocContract $fDocContract): Response
    {
        return $this->fDocContractService->getPdfTemplate($request, $fDocContract);
    }

    /**
     * @Route("/api/v1/fdoc/contract/get-address-cadastr", name="api_fdoc_contract_get_address_cadastr", methods={"GET"})
     *
     * @param Request $request
     * @param DaDataService $daDataService
     * @return JsonResponse
     */
    public function getAddressCadastr(Request $request, DaDataService $daDataService): JsonResponse
    {
        $data = $this->fDocContractService->getAddressByCadastr($request);
        return $this->json($data);
    }

    /**
     * @Route("/api/v1/fdoc/contract/download-zip/{id}", name="api_fdoc_contract_download_zip", methods={"GET"})
     * @param FDocContract|null $fDocContract
     * @return Response
     */
    public function downloadFile(?FDocContract $fDocContract): Response
    {
        if (!$fDocContract) return new Response();

        return $this->fDocContractService->getObject($fDocContract->getSignedContractLink());
    }

}
