<?php

namespace App\Shared\Domain\Response\Handlers;

use App\Http\JsonResponse;
use Slim\Psr7\Response;

class JsonResponseHandler implements ResponseHandler
{
    public const string TYPE = 'json';

    public function createResponse(array $data): Response
    {
        return new JsonResponse($data);
    }
    public function isFor(string $type): bool
    {
        return $type === self::TYPE;
    }
}
