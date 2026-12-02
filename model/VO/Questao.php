<?php
    class Questao{
        private int $id;
        private string $enunciado;
        private int $valor_questao;
        private string $materia;
        private array $alternativas = [];

        public function getId(): int {
            return $this->id;
        }

        public function getEnunciado(): string {
            return $this->enunciado;
        }

        public function getValorQuestao(): int {
            return $this->valor_questao;
        }

        public function getMateria(): string {
            return $this->materia;
        }

        public function getAlternativas(): array {
            return $this->alternativas;
        }

        public function setAlternativas(array $alternativas): void {
            $this->alternativas = $alternativas;
        }
    }