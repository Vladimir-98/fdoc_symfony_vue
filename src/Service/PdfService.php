<?php

namespace App\Service;

use Dompdf\Dompdf;
use Dompdf\Options;
use Twig\Environment;
use Symfony\Component\HttpFoundation\Response;

class PdfService
{
    private Environment $twig;

    public function __construct(Environment $twig)
    {
        $this->twig = $twig;
    }

    /**
     * @param string $html
     * @return Response
     */
    public function generatePdfContent(string $html): Response
    {
        $dompdf = $this->createDompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4');
        $dompdf->render();
        $pdfContent = $dompdf->output();

        $response = new Response($pdfContent, Response::HTTP_OK);
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'inline; filename="document.pdf"');

        return $response;
    }

    /**
     * @param string $html
     * @return string
     */
    public function generateBase64Pdf(string $html): string
    {
        $pdfContent = $this->generatePdfContent($html);
        return base64_encode($pdfContent->getContent());
    }

    /**
     * Renders a Twig template into HTML.
     *
     * @param string $templatePath
     * @param array $data
     * @return string
     */
    public function renderTemplate(string $templatePath, array $data = []): string
    {
        return $this->twig->render($templatePath, $data);
    }

    /**
     * @param string $template
     * @param string $title
     * @return string
     */
    public function getHtml(string $template, string $title): string
    {
        return "<!DOCTYPE html>
            <html lang='ru'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>$title</title>
                </head>
                <body>
                    $template
                </body>
            </html>";
    }

    /**
     * @return Dompdf
     */
    private function createDompdf(): Dompdf
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'dejavu sans');
        $options->set('isPhpEnabled', true);

        return new Dompdf($options);
    }
}
