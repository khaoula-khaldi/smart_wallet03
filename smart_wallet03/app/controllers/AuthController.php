<?php 
require_once __DIR__.'/../core/controller.php';
require_once __DIR__.'/../models/Incomes.php';

class AuthController extends Controller{
    
    private function getPostData():array{
        return [
            'name'=>$_POST['name']??null,
            'email'=>$_POST['email']??null,
            'password'=>$_POST['password']??null
            ];
    }

    public function store(){
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $date=$this->getPostData();
            $userModel = new User();
            $userModel->create($data);
            $this->redirect('/login');
        }
        $this->view('auth/register');
    }
    
    public function authenticate() { 
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->getPostData(); 
            $userModel = new User();
            if ($userModel->verifyPassword($data['email'], $data['password'])) {
                $user = $userModel->findByEmail($data['email']);
                $_SESSION['user_id'] = $user['id'];
                $this->redirect('/dashboard');
            } else {
                $this->view('auth/login', ['error' => 'Email ou mot de passe incorrect']);
            }
        }
        $this->view('auth/login');
    }
}