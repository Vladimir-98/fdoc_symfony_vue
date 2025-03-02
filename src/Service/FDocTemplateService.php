<?php


namespace App\Service;


use App\Helper\Lang;
use App\Entity\FDoc;
use App\Entity\FDocTemplate;
use App\Helper\EntityField;
use App\Response\IdResponse;
use App\DTO\FDocTemplateDTO;
use App\Form\FDocTemplateType;
use App\Response\FormResponse;
use App\Response\ListResponse;
use App\Entity\FDocClientField;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormFactoryInterface;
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
     * @return ListResponse
     */
    public function list(Request $request): ListResponse
    {
        list($items, $total) = $this->getDefaultCriteria($request, $this->fDocTemplateRep);

        $listItems = $columns = [];
        foreach ($items as $template) {
            $listItems[] = [
                'id' => $template->getId(),
                'name' => $template->getName(),
                'edit' => $this->urlGenerator->generate('api_fdoc_template_edit', ['id' => $template->getId()])
            ];
        }

        $columns = [
            ['key' => 'id', 'label' => 'ID', 'width' => '100'],
            ['key' => 'name', 'label' => Lang::trans('Name')],
            ['key' => 'edit', 'label' => Lang::trans('Edit'), 'width' => '50'],
        ];

        return new ListResponse(
            true,
            '',
            $columns,
            $listItems,
            Lang::trans('FDoc template list'),
            $total
        );
    }

    /**
     * Получить поля формы
     *
     * @param FDocTemplate|null $fDocTemplate
     * @return FormResponse
     */
    public function getForm(?FDocTemplate $fDocTemplate): FormResponse
    {
        $success = true;
        $message = '';

        if (!$fDocTemplate) {
            $fDocTemplate = new FDocTemplate();
            $title = Lang::trans('Create template');
            $actionUrl = $this->urlGenerator->generate('api_fdoc_template_create');
        } else {
            $title = Lang::trans('Edit template');
            $actionUrl = $this->urlGenerator->generate('api_fdoc_template_edit', ['id' => $fDocTemplate->getId()]);
        }

        $constants = array_merge(
            $this->entityField->getFields(new FDocClientField()),
            $this->entityField->getFields(new FDoc())
        );

        $form = $this->formFactory->create(FDocTemplateType::class, $fDocTemplate, [
            'constants' => $constants
        ]);

        $fields = $this->getFormFields($form);

        return new FormResponse($success, $message, $fields, $title, $actionUrl);
    }

    /**
     * Обновить или создать шаблон
     *
     * @param FDocTemplateDTO $request
     * @param FDocTemplate|null $fDocTemplate
     * @return IdResponse
     */
    public function editOrCreate(FDocTemplateDTO $request, ?FDocTemplate $fDocTemplate): IdResponse
    {
        if (!$fDocTemplate) $fDocTemplate = new FDocTemplate();

        $success = true;
        $requestFDocTemplate = $request->getFDocTemplate();
        $message = Lang::trans('Data saved successfully');
        $templateParent = $requestFDocTemplate->getParent()
            ? $this->em->getRepository(FDocTemplate::class)->find($requestFDocTemplate->getParent())
            : null;

        if (!$fDocTemplate) {
            $fDocTemplate = new FDocTemplate();
        }

        try {

            $fDocTemplate
                ->setName($requestFDocTemplate->getName())
                ->setParent($templateParent)
                ->setTemplate($requestFDocTemplate->getTemplate())
                ->setIsRemoved($requestFDocTemplate->getIsRemoved());

            $this->em->persist($fDocTemplate);
            $this->em->flush();

        } catch (\Exception $e) {
            $success = false;
            $message = Lang::trans('Failed to save data');
        }

        return new IdResponse(
            $fDocTemplate->getId(),
            $success,
            $message,
        );
    }
}