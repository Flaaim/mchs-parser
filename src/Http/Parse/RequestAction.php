<?php

namespace App\Http\Parse;

use App\Http\JsonResponse;
use App\Parser\Command\Command;
use App\Parser\Command\ParseCourse\Handler;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

readonly class RequestAction implements RequestHandlerInterface
{
    public function __construct(
        private Handler $handler
    ){}
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $id = $request->getParsedBody()['id'] ?? null;
        if(null === $id) {
            throw new \DomainException('id is null');
        }
        $command = new Command($id);

        $data = $this->handler->handle($command);

        return new JsonResponse($data, 200);
    }
}
