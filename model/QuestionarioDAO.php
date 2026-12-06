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
            require_once 'VO/Alternativa.php';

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

                foreach ($questoes as $q) {
                    $statementAlternativas = $this->conexao->prepare('SELECT id, descricao, resposta_correta FROM alternativa_questao WHERE id_questao = :id');
                    $statementAlternativas->bindValue(':id', $q->getId());
                    $statementAlternativas->execute();
                    $alternativas = $statementAlternativas->fetchAll(PDO::FETCH_CLASS, Alternativa::class);    

                    $q->setAlternativas($alternativas);
                }

                $questionario->setQuestoes($questoes);
            }

            return $arrayQuestionarios;
        }

        public function obterQuestionario(int $id): Questionario {
            require_once 'VO/Questionario.php';
            require_once 'VO/Questao.php';
            require_once 'VO/Alternativa.php';

            $statement = $this->conexao->prepare('SELECT q.id, q.titulo, m.nome AS materia, q.data_criacao, SUM(qst.valor_questao) AS pontuacao FROM questionario q 
                INNER JOIN materia m ON q.materia = m.id 
                INNER JOIN questionario_questao qq ON qq.id_questionario = q.id 
                INNER JOIN questao qst ON qq.id_questao = qst.id
                WHERE q.id = :id
                GROUP BY q.id, q.titulo, m.nome, q.data_criacao
                ORDER BY q.data_criacao DESC'
            );
            $statement->bindValue(':id', $id, PDO::PARAM_INT);
            
            //$statement = $this->conexao->prepare('SELECT q.id, q.titulo, m.nome AS materia, q.data_criacao FROM questionario q INNER JOIN materia m ON q.materia = m.id ORDER BY q.data_criacao DESC');
            $statement->execute();

            $questionario = $statement->fetchObject(Questionario::class);

            $statement = $this->conexao->prepare('SELECT q.* FROM questao q INNER JOIN questionario_questao qq ON qq.id_questao = q.id WHERE qq.id_questionario = :id');
            $statement->bindValue(':id', $questionario->getId(), PDO::PARAM_INT);
            $statement->execute();
            $questoes = $statement->fetchAll(PDO::FETCH_CLASS, Questao::class);

            foreach ($questoes as $q) {
                $statementAlternativas = $this->conexao->prepare('SELECT id, descricao, resposta_correta FROM alternativa_questao WHERE id_questao = :id');
                $statementAlternativas->bindValue(':id', $q->getId());
                $statementAlternativas->execute();
                $alternativas = $statementAlternativas->fetchAll(PDO::FETCH_CLASS, Alternativa::class);    

                $q->setAlternativas($alternativas);
            }

            $questionario->setQuestoes($questoes);
            

            return $questionario;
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

        public function registrarRespostaQuestionario($form): bool {
            require_once 'VO/Questionario.php';
            require_once 'VO/Questao.php';
            require_once 'VO/Alternativa.php';
        
            $statement = $this->conexao->prepare('INSERT INTO tentativa_usuario (id_questionario, id_usuario) VALUES (:id_questionario, :id_usuario)');
            $statement->bindParam(':id_questionario', $form['idQuestionario']);
            $statement->bindParam(':id_usuario', $_SESSION['id']);
            $statement->execute();

            $idTentativa = $this->conexao->lastInsertId();

            if($statement->rowCount() == 0) return false;

            $questionario = QuestionarioDAO::obterQuestionario($form['idQuestionario']);

            foreach($questionario->getQuestoes() as $questao){
                $statement = $this->conexao->prepare('INSERT INTO tentativa_questao (id_questao, id_tentativa, resposta) VALUE (:id_questao, :id_tentativa, :resposta)');
                $statement->bindValue(':id_questao', $questao->getId());
                $statement->bindValue(':id_tentativa', $idTentativa);
                $statement->bindParam(':resposta', $form["alternativa_{$questao->getId()}"]);
                $statement->execute();

                if($statement->rowCount() == 0) return false;
            }

            return true;
        }

        public function obterRespostasUsuario(int $idUsuario): array{
            $statement = $this->conexao->prepare('SELECT * FROM tentativa_usuario WHERE id_usuario = :id_usuario ORDER BY id DESC');
            $statement->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);
            $statement->execute();

            $tentativas['tentativa_usuario'] = $statement->fetchAll(PDO::FETCH_ASSOC);

            foreach($tentativas['tentativa_usuario'] as $indice => $tentativa){
                $statement = $this->conexao->prepare('SELECT * FROM tentativa_questao WHERE id_tentativa = :id_tentativa');
                $statement->bindValue(':id_tentativa', $tentativa['id']);
                $statement->execute();

                $tentativas["tentativa_questao_$indice"] = $statement->fetchAll(PDO::FETCH_ASSOC);
            }

            return $tentativas;
        }
    }