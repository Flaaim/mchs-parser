<?php

namespace App\Http;

use Slim\Psr7\Factory\StreamFactory;
use Slim\Psr7\Headers;
use Slim\Psr7\Response;
use Symfony\Component\Yaml\Yaml;

class YamlResponse extends Response
{
    public function __construct($data, int $status = 200)
    {
        parent::__construct(
            $status,
            new Headers(['Content-Type' => 'text/yaml']),
            (new StreamFactory())->createStream($this->yamlSerialize($data)),
        );
    }

    public function yamlSerialize(array $questions): string
    {
        $data = ['questions' => []];

        foreach ($questions as $question) {
            $questionData = [
                'name' => "{$question->number} . {$question->content}",
                'answers' => []
            ];

            foreach ($question->answers as $answer) {
                $questionData['answers'][] = [
                    'name' => $answer->getContent(),
                    'right' => $answer->isCorrect() ? 1 : 0
                ];
            }

            $data['questions'][] = $questionData;
        }

        return Yaml::dump($data, 3, 2, Yaml::DUMP_MULTI_LINE_LITERAL_BLOCK);
    }
}
