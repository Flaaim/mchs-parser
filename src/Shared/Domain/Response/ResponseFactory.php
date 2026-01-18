<?php

namespace App\Shared\Domain\Response;

use Slim\Psr7\Response;

readonly class ResponseFactory
{
    public function __construct(private array $responseHandlers)
    {
    }

    public function createResponse(array $result, string $type): Response
    {
        foreach ($this->responseHandlers as $handler) {
            if ($handler->isFor($type)) {
                return $handler->createResponse($result);
            }
        }
    }
}
