<?php
    require_once '../config/Conexao.php';

    class QuestionarioDAO{
        private PDO $conexao;

        public function __construct() {
            $this->conexao = Conexao::criarConexao();
        }

        public function obterQuestionarios(): array {
            require_once 'VO/Questionario.php';

            $statement = $this->conexao->prepare('SELECT * FROM questionario ORDER BY data_criacao DESC');
            $statement->bindParam(':titulo', $form['titulo']);
            $statement->bindParam(':materia', $form['materia']);
            $statement->execute();

            return $statement->fetchAll(PDO::FETCH_CLASS, Questionario::class);
        }

        public function adicionarQuestionario($form): bool {
            $statement = $this->conexao->prepare('INSERT INTO questionario (titulo, materia) VALUES (:titulo, :materia)');
            $statement->bindParam(':titulo', $form['titulo']);
            $statement->bindParam(':materia', $form['materia']);
            $statement->execute();
            
            if($statement->rowCount() == 0) return false;

            $idQuestionario = $this->conexao->lastInsertId();

            $statement = $this->conexao->prepare('SELECT * FROM questao WHERE materia = :materia ORDER BY RAND() LIMIT :quantidade');
            $statement->bindParam(':materia', $form['materia']);
            $statement->bindParam(':quantidade', $form['quantidadeQuestoes'], PDO::PARAM_INT);
            $statement->execute();
            $questoes = $statement->fetchAll();

            if($statement->rowCount() == 0) return false;

            foreach($questoes as $q){
                $statement = $this->conexao->prepare('INSERT INTO questionario_questao (id_questionario, id_questao) VALUES (:id_questionario, :id_questao)');
                $statement->bindParam(':id_questionario', $idQuestionario);
                $statement->bindParam(':id_questao', $q['id']);
                $statement->execute();

                if($statement->rowCount() == 0) return false;
            }

            return true;
        }

        public function editarQuestionario(): bool {
            
        }

        public function excluirQuestionario($idQuestionario): bool {
            $statement = $this->conexao->prepare('DELETE FROM questionario WHERE id = :id');
            $statement->bindParam(':id', $idQuestionario);
            $statement->execute();

            return $statement->rowCount() != 0;
        }
    }