<?php

namespace App\Shared\Domain\Response\Handlers;

use App\Http\YamlResponse;
use Slim\Psr7\Response;

class YamlResponseHandler implements ResponseHandler
{
    const string TYPE = 'yaml';
    public function createResponse(array $data): Response
    {
        return new YamlResponse($data);
    }

    public function isFor(string $type): bool
    {
        return $type === self::TYPE;
    }
}
