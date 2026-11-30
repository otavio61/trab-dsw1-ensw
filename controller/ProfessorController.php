<?php
    if($_SERVER['REQUEST_METHOD'] === 'GET')
        $operacao = $_GET['operacao'];
    else if ($_SERVER['REQUEST_METHOD'] === 'POST')
        $operacao = $_POST['operacao'];

    $professorController = new ProfessorController();

    switch($operacao){
        case 'obter_questoes':
            $professorController->obterQuestoes();
        break;

        case 'buscar_materias':
            $professorController->obterMateriasQuestao();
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
            require_once '../model/QuestaoDAO.php';

            session_start();

            $questoesDAO = new QuestaoDAO();

            $_SESSION['materias'] = $questoesDAO->obterMaterias();

            header('Location: ../view/area-professor/nova-questao.php');
        }

        public function adicionarQuestao(){
            require_once '../model/QuestaoDAO.php';

            session_start();

            $form = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $questoesDAO = new QuestaoDAO();

            $_SESSION['status_cadastro'] = $questoesDAO->adicionarQuestao($form);

            ProfessorController::obterQuestoes();
        }

        public function editarQuestao(){
            require_once '../model/QuestaoDAO.php';

            session_start();

            $form = filter_input_array(INPUT_POST, FILTER_DEFAULT);

            $questoesDAO = new QuestaoDAO();

            $_SESSION['status_edicao'] = $questoesDAO->editarQuestao($form);

            $_SESSION['questoes'] = $questoesDAO->obterQuestoes();

            header("Location: ../view/area-professor/editar-questao.php?id={$form['questaoId']}");
        }

        public function excluirQuestao(){
            require_once '../model/QuestaoDAO.php';

            session_start();

            $questaoId = filter_input(INPUT_GET, 'questaoId', FILTER_SANITIZE_NUMBER_INT);

            $questoesDAO = new QuestaoDAO();

            $_SESSION['status_cadastro_alternativa'] = $questoesDAO->excluirQuestao($questaoId);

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
    }