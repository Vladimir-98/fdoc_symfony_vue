<?php


namespace App\Service;


use App\Entity\FDoc;
use App\Entity\FDocClientField;
use App\Entity\FDocTemplate;
use App\Form\FDocTemplateType;
use App\Helper\EntityField;
use App\Helper\Lang;
use App\Service\FDoc\FDocService;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class FDocTemplateService extends BaseService
{
    private EntityRepository $fDocTemplateRep;

    public function __construct(
        private EntityField $entityField,
        private EntityManagerInterface $em,
        private FormFactoryInterface $formFactory,
        private UrlGeneratorInterface $urlGenerator,
    )
    {
        $this->fDocTemplateRep = $em->getRepository(FDocTemplate::class);
    }

    /**
     * Список документов
     *
     * @param Request $request
     * @return array
     */
    public function list(Request $request): array
    {
        list($items, $total) = $this->getDefaultCriteria($request, $this->fDocTemplateRep);

        $data['total'] = $total;
        $data['title'] = Lang::trans('FDoc template list');

        foreach ($items as $template) {
            $data['items'][] = [
                'id' => $template->getId(),
                'name' => $template->getName(),
                'edit' => $this->urlGenerator->generate('api_fdoc_template_edit', ['id' => $template->getId()])
            ];
        }

        $data['columns'] = [
            ['key' => 'id', 'label' => 'ID', 'width' => '100'],
            ['key' => 'name', 'label' => Lang::trans('Name')],
            ['key' => 'edit', 'label' => Lang::trans('Edit'), 'width' => '50'],
        ];

        return $data;
    }

    /**
     * Обновить или создать шаблон
     *
     * @param Request $request
     * @param FDocTemplate|null $fDocTemplate
     * @return array
     */
    public function editOrCreate(Request $request, ?FDocTemplate $fDocTemplate): array
    {
        $success = true;
        $message = '';

        if (!$fDocTemplate) {
            $fDocTemplate = new FDocTemplate();
        }

        $constants = array_merge(
            $this->entityField->getFields(new FDocClientField()),
            $this->entityField->getFields(new FDoc(), FDocService::FDOC_FIELDS)
        );

        $form = $this->formFactory->create(FDocTemplateType::class, $fDocTemplate, [
            'constants' => $constants
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            try {
                $this->em->persist($fDocTemplate);
                $this->em->flush();

                $success = true;
                $message = Lang::trans('Data saved successfully');
            } catch (\Exception $e) {
                $success = false;
                $message = Lang::trans('Failed to save data');
            }

        } else if ($form->isSubmitted() && !$form->isValid()) {
            $success = false;
            $message = Lang::trans('Failed to save data');
        }

        if (null === $fDocTemplate->getId()) {
            $title = Lang::trans('Create template');
            $actionUrl = $this->urlGenerator->generate('api_fdoc_template_create');
        } else {
            $title = Lang::trans('Edit template');
            $actionUrl = $this->urlGenerator->generate('api_fdoc_template_edit', ['id' => $fDocTemplate->getId()]);
        }

        return [
            'title' => $title,
            'status' => $success,
            'message' => $message,
            'actionUrl' => $actionUrl,
            'fields' => $this->getFormFields($form),
        ];
    }
}