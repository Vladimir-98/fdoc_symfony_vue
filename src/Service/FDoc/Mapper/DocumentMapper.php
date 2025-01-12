<?php


namespace App\Service\FDoc\Mapper;

use App\Entity\FDocContract;
use App\Entity\FDocTemplate;
use App\Service\FDoc\FDocService;
use App\Service\FDoc\Model\Document;
use App\Service\FDoc\Model\DocumentCollection;

class DocumentMapper
{
    /**
     * @param FDocContract $fDocContract
     * @param Document $document
     * @param FDocTemplate $fDocTemplate
     * @param callable $getPdfCallback
     */
    public static function map(
        FDocContract $fDocContract,
        Document $document,
        FDocTemplate $fDocTemplate,
        callable $getPdfCallback
    ): void
    {
        $id = FDocService::getNumberDocument($fDocContract, $fDocTemplate->getId());
        $name = $fDocTemplate->getName();

        $document
            ->setId($id)
            ->setName($name)
            ->setFile($getPdfCallback($fDocContract, $fDocTemplate));
    }

    /**
     *
     * @param array $fDocTemplates
     * @param FDocContract $fDocContract
     * @param callable $getPdfCallback
     * @return DocumentCollection
     */
    public static function mapDocuments(
        array $fDocTemplates,
        FDocContract $fDocContract,
        callable $getPdfCallback
    ): DocumentCollection
    {
        $documents = new DocumentCollection();

        foreach ($fDocTemplates as $fDocTemplate) {
            $document = new Document();
            self::map($fDocContract, $document, $fDocTemplate, $getPdfCallback);
            $documents->add($document);
        }

        return $documents;
    }

}
