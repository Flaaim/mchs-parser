<?php

namespace App\Parser\Command\ParseCourse;

use App\Parser\Command\Command;
use App\Parser\Command\ParseQuestion\Handler as ParseQuestionHandler;
use App\Parser\Service\QuestionBuilder;
use App\Shared\Domain\Response\QuestionResponse;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

readonly class Handler
{
    public function __construct(
        private ParseQuestionHandler $parseQuestionHandler,
        private QuestionBuilder $builder,
    ){}
    public function handle(Command $command): array
    {
        $collection = new ArrayCollection();

        $result = $this->parseQuestionHandler->handle($command);
        $this->buildQuestion($result, $collection);
        $k = 1;
        while ($k <= 571){
            $result = $this->parseQuestionHandler->handle(new Command($command->id, $result['valid_answer']));
            $this->buildQuestion($result, $collection);
            $k++;
        }
        return $collection->toArray();
    }

    private function buildQuestion(array $result, Collection $collection): void
    {
        $question = $this->builder->build($result);
        $collection->add(QuestionResponse::fromQuestion($question));
    }

}
