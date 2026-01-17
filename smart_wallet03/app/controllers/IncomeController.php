<?php
require_once __DIR__.'/../core/controller.php';
require_once __DIR__.'/../models/Incomes.php';

class IncomesController extends Controller{

    public function index(){
        $incomesModel = new Incomes();
        $incomes = $incomesModel->getByUser($_SESSION['user_id']);
        $this->view('incomes/index',['incomes'=>$incomes]);
    }

    public function create(){
        $this->view('incomes/create');
    }

    public function store(){
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $incomesModel = new Incomes();
            $data=[
                'user_id'=>$_SESSION['user_id'],
                'amount'=>$_POST['amount'],
                'category_id'=>$_POST['category_id'],
                'description'=>$_POST['description']
            ];

            $incomesModel->create($data);
            $this->redirect('/incomes');
        }
        $this->view('incomes/create');
    }

    public function delete($id){
        $incomesModel = new Incomes();
        $incomesModel->delete($id,$_SESSION['user_id']);
        $this->redirection('/incomes');
    }


}