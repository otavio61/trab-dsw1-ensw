<?php
    class Materia{
        private int $id;
        private string $nome;

        public function getId(): int {
            return $this->id;
        }

        public function getNome(): string {
            return $this->nome;
        }
    }