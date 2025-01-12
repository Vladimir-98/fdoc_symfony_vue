<?php

namespace App\Controller\Api\V1;

use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\Component\Translation\Loader\YamlFileLoader;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class TranslationController extends AbstractController
{
    /**
     * @Route("/api/v1/translations", name="api_translations", methods={"POST"})
     * @param TranslatorInterface $translator
     * @return JsonResponse
     */
    public function getTranslations(TranslatorInterface $translator): JsonResponse
    {
        $loader = new YamlFileLoader();
        $translator->addLoader('yaml', $loader);

        $translations = [
            'en' => $this->loadTranslations($translator, 'en'),
            'ru' => $this->loadTranslations($translator, 'ru'),
        ];

        return new JsonResponse($translations);
    }

    /**
     * @param TranslatorInterface $translator
     * @param string $locale
     * @return array
     */
    private function loadTranslations(TranslatorInterface $translator, string $locale): array
    {
        $translator->addResource('yaml', "/../../translations/system.{$locale}.yaml", $locale);

        $translatedMessages = [];
        foreach ($translator->getCatalogue($locale)->all() as $domain => $messages) {
            foreach ($messages as $key => $value) {
                $translatedMessages[$key] = $value;
            }
        }

        return $translatedMessages;
    }
}
