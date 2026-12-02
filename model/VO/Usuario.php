<?php
    class Usuario{
        private int $id;   
        private string $nome;
        private string $data_nascimento;
        private string $email;
        private string $senha;
        private int $tipo_usuario;

        public function getId(): int {
            return $this->id;
        }

        public function getNome(): string {
            return $this->nome;
        }

        public function getDataNacimento(): string {
            return $this->data_nascimento;
        }

        public function getEmail(): string {
            return $this->email;
        }

        public function getSenha(): string {
            return $this->senha;
        }

        public function getTipoUsuario(): int {
            return $this->tipo_usuario;
        }
    }