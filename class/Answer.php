<?php

class Answer {
    public const BONNE_REPONSE = true;

    private string $text;
    private bool $isCorrect;

    public function __construct(string $text, bool $isCorrect = false) {
        $this->text = $text;
        $this->isCorrect = $isCorrect;
    }

    public function getText(): string {
        return $this->text;
    }

    public function isCorrect(): bool {
        return $this->isCorrect;
    }
}
?>