<?php

class Qcm {
    private array $questions = [];

    public function addQuestion(Question $question): void {
        $this->questions[] = $question;
    }

    public function generate(): void {
        echo '<div class="qcm">';

        foreach ($this->questions as $question) {
            echo '<div class="question-block">';
            echo '<h3>' . htmlspecialchars($question->getText()) . '</h3>';

            echo '<ul>';
            foreach ($question->getAnswers() as $answer) {
                echo '<li>';
                echo htmlspecialchars($answer->getText());
                if ($answer->isCorrect()) {
                    echo ' ✅';
                }
                echo '</li>';
            }
            echo '</ul>';

            echo '<p class="explication"><strong>Explication :</strong> ' 
                . htmlspecialchars($question->getExplications()) 
                . '</p>';

            echo '</div>';
        }

        echo '</div>';
    }
}
?>
