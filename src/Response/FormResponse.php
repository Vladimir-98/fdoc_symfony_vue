<?php


namespace App\Response;

use App\Model\Form\FormField;
use OpenApi\Annotations as OA;

class FormResponse extends BaseResponse
{

    /**
     * @OA\Property(type="string", default="Форма для создания")
     *
     * @var string
     */
    public string $title;

    /**
     * @OA\Property(type="string", default="/form/add")
     *
     * @var string
     */
    public string $actionUrl;

    /**
     * @var FormField []|array
     */
    public FormField|array $fields;

    /**
     * @param bool $status
     * @param string $message
     * @param array|FormField $fields
     * @param string $title
     * @param string $actionUrl
     */
    public function __construct(
        bool $status,
        string $message,
        array|FormField $fields,
        string $title,
        string $actionUrl
    )
    {
        $this->title = $title;
        $this->actionUrl = $actionUrl;
        $this->fields = $fields;
        parent::__construct($status, $message);
    }

}