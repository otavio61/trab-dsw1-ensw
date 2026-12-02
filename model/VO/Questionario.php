<?php
    class Questionario{
        private int $id;
        private string $titulo;
        private string $materia;
        private string $data_criacao;
        private int $pontuacao;

        public function getId(): int {
            return $this->id;
        }

        public function getTitulo(): string {
            return $this->titulo;
        }

        public function getMateria(): string {
            return $this->materia;
        }

        public function getDataCriacao(): string {
            return $this->data_criacao;
        }

        public function getPontuacao(): int {
            return $this->pontuacao;
        }
    }