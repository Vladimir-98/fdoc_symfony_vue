<?php


namespace App\Response;

use App\Model\Form\FormField;

class FormContractResponse extends FormResponse
{

    /**
     * @var string|null
     */
    public ?string $sendUrl = null;

    /**
     * @var array|null
     */
    public ?array $pdfUrls = null;

    /**
     * @var string|null
     */
    public ?string $pdfLink = null;

    /**
     * @param bool $status
     * @param string $message
     * @param array|FormField $fields
     * @param string $title
     * @param string $actionUrl
     * @param string|null $sendUrl
     * @param array|null $pdfUrls
     * @param string|null $pdfLink
     */
    public function __construct(
        bool $status,
        string $message,
        array|FormField $fields,
        string $title,
        string $actionUrl,
        ?string $sendUrl = null,
        ?array $pdfUrls = null,
        ?string $pdfLink = null
    )
    {
        $this->sendUrl = $sendUrl;
        $this->pdfUrls = $pdfUrls;
        $this->pdfLink = $pdfLink;
        parent::__construct($status, $message, $fields, $title, $actionUrl);
    }

}