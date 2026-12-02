<?php
    require_once '../config/Conexao.php';

    class QuestionarioDAO{
        private PDO $conexao;

        public function __construct() {
            $this->conexao = Conexao::criarConexao();
        }

        public function obterQuestionarios(): array {
            require_once 'VO/Questionario.php';
            require_once 'VO/Questao.php';

            $statement = $this->conexao->prepare('SELECT q.id, q.titulo, m.nome AS materia, q.data_criacao, SUM(qst.valor_questao) AS pontuacao FROM questionario q 
                INNER JOIN materia m ON q.materia = m.id 
                INNER JOIN questionario_questao qq ON qq.id_questionario = q.id 
                INNER JOIN questao qst ON qq.id_questao = qst.id
                GROUP BY q.id, q.titulo, m.nome, q.data_criacao
                ORDER BY q.data_criacao DESC;'
            );
            
            //$statement = $this->conexao->prepare('SELECT q.id, q.titulo, m.nome AS materia, q.data_criacao FROM questionario q INNER JOIN materia m ON q.materia = m.id ORDER BY q.data_criacao DESC');
            $statement->execute();

            $arrayQuestionarios = $statement->fetchAll(PDO::FETCH_CLASS, Questionario::class);

            foreach($arrayQuestionarios as $questionario){
                $statement = $this->conexao->prepare('SELECT q.* FROM questao q INNER JOIN questionario_questao qq ON qq.id_questao = q.id WHERE qq.id_questionario = :id');
                $statement->bindValue(':id', $questionario->getId(), PDO::PARAM_INT);
                $statement->execute();
                $questoes = $statement->fetchAll(PDO::FETCH_CLASS, Questao::class);
                
                $questionario->setQuestoes($questoes);
            }

            return $arrayQuestionarios;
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

        public function editarQuestionario($form): bool {
            $statement = $this->conexao->prepare('UPDATE questionario SET titulo = :titulo WHERE id = :id');
            $statement->bindParam(':titulo', $form['titulo']);
            $statement->bindParam(':id', $form['questionarioId']);
            $statement->execute();

            return $statement->rowCount() != 0;
        }

        public function excluirQuestionario($idQuestionario): bool {
            $statement = $this->conexao->prepare('DELETE FROM questionario WHERE id = :id');
            $statement->bindParam(':id', $idQuestionario);
            $statement->execute();

            return $statement->rowCount() != 0;
        }
    }