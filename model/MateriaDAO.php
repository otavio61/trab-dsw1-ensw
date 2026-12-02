<?php
    require_once '../config/Conexao.php';

    class MateriaDAO{
        private PDO $conexao;

        public function __construct() {
            $this->conexao = Conexao::criarConexao();
        }

        public function obterMaterias(): array {
            require_once 'VO/Materia.php';

            $statement = $this->conexao->prepare('SELECT * FROM materia ORDER BY id DESC');
            $statement->execute();

            return $statement->fetchAll(PDO::FETCH_CLASS, Materia::class);
        }
    }