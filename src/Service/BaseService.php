<?php

namespace App\Service;

use App\Helper\Lang;
use Doctrine\ORM\EntityRepository;
use Doctrine\Common\Collections\Criteria;
use Symfony\Component\HttpFoundation\Request;

class BaseService
{

    /**
     * @param Request $request
     * @param EntityRepository $repository
     * @param array $conditions
     * @return string[]
     */
    protected function getDefaultCriteria(
        Request $request,
        EntityRepository $repository,
        $conditions = []
    ): array
    {
        if (!$repository) {
            return [[], []];
        }

        $page = (int)$request->query->get('page', 1);
        $limit = (int)$request->query->get('limit', 10);

        $offset = ($page - 1) * $limit;

        $criteria = Criteria::create()
            ->setFirstResult($offset)
            ->setMaxResults($limit);

        if(isset($conditions['responsibleEmployee'])) {
            $employee = $conditions['responsibleEmployee'];
            $criteria->andWhere(Criteria::expr()->eq('responsibleEmployee', $employee));
        }

        $items = $repository->matching($criteria);
        $total = $repository->count([]);

        return [$items, $total];
    }

    /**
     * @param object $form
     * @return array
     */
    protected function getFormFields(object $form): array
    {
        $fields = [];

        $formView = $form->createView();
        $values = [];
        foreach ($formView as $key => $value) {


            if (!empty($value->children)) {
                foreach ($value->children as $name => $child) {
                    $this->getFormField($child, $fields);
                }
            }

            $this->getFormField($value, $fields);
        }

        return $fields;
    }

    /**
     * @param $child
     * @param $fields
     */
    private function getFormField($child, &$fields)
    {
        if (isset($child->vars['attr']['class']) && in_array('nested-form', explode(' ', $child->vars['attr']['class']))) {
            return;
        }

        $required = $child->vars['required'] ?? false;

        $choices = [];
        if (isset($child->vars['choices'])) {
            if (!$required) {
                $choices[] = [
                    'label' => Lang::trans('Leave empty'),
                    'value' => '',
                ];
            }
            foreach ($child->vars['choices'] as $choice) {
                $choices[] = [
                    'label' => $choice->label,
                    'value' => $choice->value,
                ];
            }
        }

//        $errors = [];
//        if (!empty($child->vars['errors'])) {
//            foreach ($child->vars['errors'] as $error) {
//                $errors[] = $error->getMessage();
//            }
//        }

        $typeMap = [
            'textarea' => 'textarea', 'choice' => 'choice',
            'submit' => 'submit', 'hidden' => 'hidden', 'date' => 'date'
        ];
        $type = 'text';
        foreach ($child->vars['block_prefixes'] as $prefix) {
            if (isset($typeMap[$prefix])) {
                $type = $typeMap[$prefix];
                break;
            }
        }

        $fields[] = [
            'type' => $type,
//            'errors' => $errors,
            'required' => $required,
            'id' => $child->vars['id'],
            'attr' => $child->vars['attr'],
            'help' => $child->vars['help'] ?? null,
            'label' => $child->vars['label'],
            'name' => $child->vars['full_name'],
            'value' => $child->vars['value'] ?? '',
            'disabled' => $child->vars['disabled'],
            'choices' => $choices,
        ];
    }

    /**
     * @param string $login
     * @param string $password
     * @return string
     */
    public function getGrant(string $login, string $password): string
    {
        return base64_encode($login . ':' . $password);
    }
}