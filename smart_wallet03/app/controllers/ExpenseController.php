<?php
require_once __DIR__.'/../core/Controller.php';
require_once __DIR__.'/../models/Expenses.php';

class ExpensesController extends Controller {

    public function index() {
        $expensesModel = new Expenses();
        $expenses = $expensesModel->getByUser($_SESSION['user_id']);
        $this->view('expenses/index', ['expenses' => $expenses]);
    }

    public function create() {
        $this->view('expenses/create');
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $expensesModel = new Expenses();
            $data = [
                'user_id' => $_SESSION['user_id'],
                'amount' => $_POST['amount'],
                'category_id' => $_POST['category_id'],
                'description' => $_POST['description']
            ];

            $expensesModel->create($data);
            $this->redirect('/expenses');
        }
    }


    public function delete($id) {
        $expensesModel = new Expenses();
        $expensesModel->delete($id, $_SESSION['user_id']);
        $this->redirect('/expenses');
    }
}
