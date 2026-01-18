<?php

namespace App\Http\Parse;

use App\Parser\Command\Command;
use App\Parser\Command\ParseCourse\Handler;
use App\Shared\Domain\Response\Handlers\HtmlResponseHandler;
use App\Shared\Domain\Response\Handlers\JsonResponseHandler;
use App\Shared\Domain\Response\Handlers\YamlResponseHandler;
use App\Shared\Domain\Response\ResponseFactory;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Twig\Environment;

readonly class RequestAction implements RequestHandlerInterface
{
    public function __construct(
        private Handler $handler,
        private Environment $twig,
    ) {
    }
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $data = $request->getParsedBody() ?? [];

        $command = new Command($data['id']);

        $parsingResult = $this->handler->handle($command);

        $factory = new ResponseFactory([new HtmlResponseHandler($this->twig), new YamlResponseHandler(), new JsonResponseHandler()]);

        return $factory->createResponse($parsingResult, $data['type'] ?? 'json');
    }
}
