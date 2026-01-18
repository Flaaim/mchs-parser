<?php

namespace App\Shared\Domain\Response\Handlers;

use Slim\Psr7\Response;

interface ResponseHandler
{
    public function createResponse(array $data): Response;
    public function isFor(string $type): bool;
}
