<?php
    require_once '../config/Conexao.php';

    class QuestaoDAO{
        private PDO $conexao;

        public function __construct() {
            $this->conexao = Conexao::criarConexao();
        }

        public function obterQuestoes(): array {
            require_once 'VO/Questao.php';

            $statement = $this->conexao->prepare('SELECT q.id, q.enunciado, q.valor_questao, m.nome AS materia FROM questao q INNER JOIN materia m ON q.materia = m.id ORDER BY q.id DESC');
            $statement->execute();

            $arrayQuestoes = [];

            $count = 0;

            foreach ($statement->fetchAll() as $registroQuestao) {
                $statementAlternativas = $this->conexao->prepare('SELECT id, descricao, resposta_correta FROM alternativa_questao WHERE id_questao = :id');
                $statementAlternativas->bindParam(':id', $registroQuestao['id']);
                $statementAlternativas->execute();
                $alternativas = $statementAlternativas->fetchAll();    

                $questao = new Questao();
                $questao->id = $registroQuestao['id'];    
                $questao->enunciado = $registroQuestao['enunciado'];    
                $questao->valor_questao = $registroQuestao['valor_questao'];    
                $questao->materia = $registroQuestao['materia'];    
                $questao->alternativas = $alternativas;

                $arrayQuestoes[$count++] = $questao;
            }
            
            return $arrayQuestoes;
        }   

        public function adicionarQuestao($form): bool {
            $statement = $this->conexao->prepare('INSERT INTO questao (enunciado, valor_questao, materia) VALUES (:enunciado, :valor_questao, :materia)');
            $statement->bindParam(':enunciado', $form['enunciado']);
            $statement->bindParam(':valor_questao', $form['valorQuestao']);
            $statement->bindParam(':materia', $form['materia']);
            $statement->execute();

            return $statement->rowCount() != 0;
        }

        public function editarQuestao($form): bool {
            $statement = $this->conexao->prepare('UPDATE questao SET enunciado = :enunciado, valor_questao = :valor_questao WHERE id = :id');
            $statement->bindParam(':enunciado', $form['enunciado']);
            $statement->bindParam(':valor_questao', $form['valorQuestao']);
            $statement->bindParam(':id', $form['questaoId']);
            $statement->execute();

            return $statement->rowCount() != 0;
        }

        public function excluirQuestao($questaoId): bool {
            $statement = $this->conexao->prepare('DELETE FROM questao WHERE id = :id');
            $statement->bindParam(':id', $questaoId);
            $statement->execute();

            return $statement->rowCount() != 0; 
        }

        public function adicionarAlternativaQuestao($form): bool {
            $statement = $this->conexao->prepare('INSERT INTO alternativa_questao (id_questao, descricao, resposta_correta) VALUES (:id_questao, :descricao, :resposta_correta)');
            $statement->bindParam(':id_questao', $form['questaoId']);
            $statement->bindParam(':descricao', $form['descricao']);
            $statement->bindParam(':resposta_correta', $form['respostaCorreta']);
            $statement->execute();

            return $statement->rowCount() != 0;
        }

        public function editarAlternativaQuestao($form): bool {
            $statement = $this->conexao->prepare('UPDATE alternativa_questao SET descricao = :descricao, resposta_correta = :resposta_correta WHERE id = :id');
            $statement->bindParam(':descricao', $form['descricao']);
            $statement->bindParam(':resposta_correta', $form['respostaCorreta']);
            $statement->bindParam(':id', $form['alternativaId']);
            $statement->execute();

            return $statement->rowCount() != 0;
        }

        public function excluirAlternativaQuestao($alternativaId): bool {
            $statement = $this->conexao->prepare('DELETE FROM alternativa_questao WHERE id = :id');
            $statement->bindParam(':id', $alternativaId);
            $statement->execute();

            return $statement->rowCount() != 0;
        }

        public function adicionarQuestionario($form): bool {
            $statement = $this->conexao->prepare('INSERT INTO questionario (titulo, materia) VALUES (:titulo, :materia)');
            $statement->bindParam(':titulo', $form['titulo']);
            $statement->bindParam(':materia', $form['materia']);
            $statement->execute();
            
            if($statement->rowCount() != 0){
                $idQuestionario = $this->conexao->lastInsertId();

                $statement = $this->conexao->prepare('SELECT * FROM questao WHERE materia = :materia ORDER BY RAND() LIMIT :quantidade');
                $statement->bindParam(':materia', $form['materia']);
                $statement->bindParam(':quantidade', $form['quantidadeQuestoes']);
                $statement->execute();
                $questoes = $statement->fetchAll();

                foreach($questoes as $q){
                    $statement = $this->conexao->prepare('INSERT INTO questionario_questao (id_questionario, id_questao) VALUES (:id_questionario, :id_questao)');
                    $statement->bindParam(':id_questionario', $idQuestionario);
                    $statement->bindParam(':id_questao', $q['id']);
                    $statement->execute();
                }
            }
        }

        public function editarQuestionario(): bool {
            
        }

        public function excluirQuestionario(): bool {
            
        }

        public function obterMaterias(): array {
            $statement = $this->conexao->prepare('SELECT * FROM materia ORDER BY id DESC');
            $statement->execute();

            return $statement->fetchAll();
        }
    }