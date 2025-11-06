<?php

class Question {
    private string $text;
    private array $answers = [];
    private string $explications = '';

    public function __construct(string $text) {
        $this->text = $text;
    }

    public function addAnswer(Answer $answer): void {
        $this->answers[] = $answer;
    }

    public function setExplications(string $explications): void {
        $this->explications = $explications;
    }

    public function getText(): string {
        return $this->text;
    }

    public function getAnswers(): array {
        return $this->answers;
    }

    public function getExplications(): string {
        return $this->explications;
    }
}
?>