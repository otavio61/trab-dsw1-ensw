<?php
    class Alternativa{
        private int $id;
        // private int $id_questao;
        private string $descricao;
        private bool $resposta_correta;

        public function getId(): int {
            return $this->id;
        }

        // public function getIdQuestao(): int {
        //     return $this->id_questao;
        // }

        public function getDescricao(): string {
            return $this->descricao;
        }

        public function isRespostaCorreta(): bool {
            return $this->resposta_correta;
        }
    }