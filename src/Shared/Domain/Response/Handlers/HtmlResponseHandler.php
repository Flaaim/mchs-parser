<?php

namespace App\Shared\Domain\Response\Handlers;

use App\Http\HtmlResponse;
use Slim\Psr7\Response;
use Twig\Environment;

class HtmlResponseHandler implements ResponseHandler
{
    public function __construct(
        private readonly Environment $twig
    ) {
    }

    public const string TYPE = 'html';
    public function createResponse(array $data): Response
    {
        return new HtmlResponse(
            $this->twig->render('course.html.twig', ['result' => $data])
        );
    }

    public function isFor(string $type): bool
    {
        return $type === self::TYPE;
    }
}
