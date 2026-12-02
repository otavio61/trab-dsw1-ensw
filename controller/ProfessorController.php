<?php
    if($_SERVER['REQUEST_METHOD'] === 'GET'){
        $operacao = $_GET['operacao'];
        $professorController = new ProfessorController();
        
        switch($operacao){
            case 'obter_questoes':
                $professorController->obterQuestoes();
            break;

            case 'buscar_materias_questao':
                $professorController->obterMateriasQuestao();
            break;

            case 'buscar_materias_questionario':
                $professorController->obterMateriasQuestionario();
            break;

            case 'excluir_questao':
                $professorController->excluirQuestao();
            break;

            case 'excluir_alternativa_questao':
                $professorController->excluirAlternativaQuestao();
            break;

            case 'buscar_questionarios':
                $professorController->obterQuestionarios();
            break;

            case 'excluir_questionario':
                $professorController->excluirQuestionario();
            break;

            default:    
                header('Location: ../');

        }

    }else if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $operacao = $_POST['operacao'];
        $professorController = new ProfessorController();

        switch($operacao){
            case 'cadastrar_questao':
                $professorController->adicionarQuestao();
            break;        
            
            case 'editar_questao':
                $professorController->editarQuestao();
            break;

            case 'cadastrar_alternativa_questao':
                $professorController->adicionarAlternativaQuestao();
            break;

            case 'editar_alternativa_questao':
                $professorController->editarAlternativaQuestao();
            break;

            case 'cadastrar_questionario':
                $professorController->adicionarQuestionario();
            break;

            case 'editar_questionario':
                //
            break;

            default:    
                header('Location: ../');
                exit;
        }
    }else{
        header('Location: ../');
    }


    switch($operacao){
        case 'obter_questoes':
            $professorController->obterQuestoes();
        break;

        case 'buscar_materias_questao':
            $professorController->obterMateriasQuestao();
        break;

        case 'buscar_materias_questionario':
            $professorController->obterMateriasQuestionario();
        break;

        case 'cadastrar_questao':
            $professorController->adicionarQuestao();
        break;        
        
        case 'editar_questao':
            $professorController->editarQuestao();
        break;
            
        case 'excluir_questao':
            $professorController->excluirQuestao();
        break;

        case 'cadastrar_alternativa_questao':
            $professorController->adicionarAlternativaQuestao();
        break;

        case 'editar_alternativa_questao':
            $professorController->editarAlternativaQuestao();
        break;

        case 'excluir_alternativa_questao':
            $professorController->excluirAlternativaQuestao();
        break;

        case 'buscar_questionarios':
            $professorController->obterQuestionarios();
        break;

        case 'cadastrar_questionario':
            $professorController->adicionarQuestionario();
        break;

        case 'editar_questionario':

        break;

        case 'excluir_questionario':
            $professorController->excluirQuestionario();
        break;

        default:    
            header('Location: ../');
            exit;
    }

    class ProfessorController{
        public function obterQuestoes(){
            require_once '../model/QuestaoDAO.php';

            session_start();

            $questoesDAO = new QuestaoDAO();

            $_SESSION['questoes'] = $questoesDAO->obterQuestoes();

            header('Location: ../view/area-professor/questoes.php');
        }

        public function obterMateriasQuestao(){
            require_once '../model/MateriaDAO.php';

            session_start();

            $materiaDAO = new MateriaDAO();

            $_SESSION['materias'] = $materiaDAO->obterMaterias();

            header('Location: ../view/area-professor/nova-questao.php');
        }

        public function obterMateriasQuestionario(){
            require_once '../model/MateriaDAO.php';

            session_start();

            $materiaDAO = new MateriaDAO();

            $_SESSION['materias'] = $materiaDAO->obterMaterias();

            header('Location: ../view/area-professor/novo-questionario.php');
        }

        public function adicionarQuestao(){
            require_once '../model/QuestaoDAO.php';

            session_start();

            $form = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $questoesDAO = new QuestaoDAO();

            $_SESSION['status_cadastro_questao'] = $questoesDAO->adicionarQuestao($form);

            ProfessorController::obterQuestoes();
        }

        public function editarQuestao(){
            require_once '../model/QuestaoDAO.php';

            session_start();

            $form = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $questoesDAO = new QuestaoDAO();

            $_SESSION['status_edicao_questao'] = $questoesDAO->editarQuestao($form);

            $_SESSION['questoes'] = $questoesDAO->obterQuestoes();

            header("Location: ../view/area-professor/editar-questao.php?id={$form['questaoId']}");
        }

        public function excluirQuestao(){
            require_once '../model/QuestaoDAO.php';

            session_start();

            $idQuestao = filter_input(INPUT_GET, 'idQuestao', FILTER_SANITIZE_NUMBER_INT);

            $questoesDAO = new QuestaoDAO();

            $_SESSION['status_exclusao_questao'] = $questoesDAO->excluirQuestao($idQuestao);

            ProfessorController::obterQuestoes();
        }

        public function adicionarAlternativaQuestao(){
            require_once '../model/QuestaoDAO.php';

            session_start();

            $form = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $questoesDAO = new QuestaoDAO();

            $_SESSION['status_cadastro_alternativa'] = $questoesDAO->adicionarAlternativaQuestao($form);

            $_SESSION['questoes'] = $questoesDAO->obterQuestoes();

            header("Location: ../view/area-professor/editar-questao.php?id={$form['questaoId']}");
        }

        public function editarAlternativaQuestao(){
            require_once '../model/QuestaoDAO.php';

            session_start();

            $form = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $questoesDAO = new QuestaoDAO();

            $_SESSION["status_edicao_alternativa_{$form['alternativaId']}"] = $questoesDAO->editarAlternativaQuestao($form);

            $_SESSION['questoes'] = $questoesDAO->obterQuestoes();

            header("Location: ../view/area-professor/editar-questao.php?id={$form['questaoId']}");
        }

        public function excluirAlternativaQuestao(){
            require_once '../model/QuestaoDAO.php';

            session_start();

            $alternativaId = filter_input(INPUT_GET, 'alternativaId', FILTER_SANITIZE_NUMBER_INT);
            $questaoId = filter_input(INPUT_GET, 'questaoId', FILTER_SANITIZE_NUMBER_INT);

            $questoesDAO = new QuestaoDAO();
            
            $_SESSION['status_exclusao_alternativa'] = $questoesDAO->excluirAlternativaQuestao($alternativaId);

            $_SESSION['questoes'] = $questoesDAO->obterQuestoes();

            header("Location: ../view/area-professor/editar-questao.php?id=$questaoId");
        }

        public function obterQuestionarios(){
            require_once '../model/QuestionarioDAO.php';

            session_start();

            $questionarioDAO = new QuestionarioDAO();

            $_SESSION['questionarios'] = $questionarioDAO->obterQuestionarios();

            header("Location: ../view/area-professor/questionarios.php");   
        }

        public function adicionarQuestionario(){
            require_once '../model/QuestionarioDAO.php';

            session_start();

            $form = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $questionarioDAO = new QuestionarioDAO();

            $_SESSION['status_cadastro_questionario'] = $questionarioDAO->adicionarQuestionario($form);

            ProfessorController::obterQuestionarios();
        }
        
        public function editarQuestionario(){
            require_once '../model/QuestionarioDAO.php';

            session_start();

            $form = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $questionarioDAO = new QuestionarioDAO();

            $_SESSION['status_edicao_questionario'] = $questionarioDAO->editarQuestionario($form);
        }

        public function excluirQuestionario(){
            require_once '../model/QuestionarioDAO.php';

            session_start();
            
            $idQuestionario = filter_input(INPUT_GET, 'idQuestionario', FILTER_SANITIZE_NUMBER_INT);

            $questionarioDAO = new QuestionarioDAO();

            $_SESSION['status_exclusao_questionario'] = $questionarioDAO->excluirQuestionario($idQuestionario);

            ProfessorController::obterQuestionarios();
        }
    }