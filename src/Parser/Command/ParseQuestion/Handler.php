<?php

namespace App\Parser\Command\ParseQuestion;

use App\Parser\Command\Command;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

readonly class Handler
{
    public function __construct(
        private Client $client,
    ) {
    }

    public function handle(Command $command): array
    {
        $formParams = [];
        if ($command->answerId !== null) {
            $formParams = [
                'form_params' => [
                    'answer' => $command->answerId,
                ]
            ];
        }
        try {
            $response = $this->client->post('https://digital.mchs.gov.ru/testing/api/instance/' . $command->id, $formParams);
            return $this->parseResponse($response->getBody()->getContents());
        } catch (GuzzleException $e) {
            throw new \DomainException($e->getMessage());
        }
    }

    private function parseResponse(string $response): array
    {
        $result = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
        if (null === $result) {
            return [];
        }
        return $result;
    }
}
