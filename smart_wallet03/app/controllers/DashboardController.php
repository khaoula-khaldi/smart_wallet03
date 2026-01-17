<?php
require_once __DIR__ . '/../core/Controller.php';

require_once __DIR__ . '/../models/Income.php';
require_once __DIR__ . '/../models/Expense.php';
require_once __DIR__ . '/../models/Category.php';


class DashboardController extends Controller {

    public function index() {
        $incomeModel = new Income();
        $expenseModel = new Expense();
        $categoryModel = new Category();

        $incomes = $incomeModel->getByUser($_SESSION['user_id']);
        $expenses = $expenseModel->getByUser($_SESSION['user_id']);
        $categories = $categoryModel->getAll();

        $this->view('dashboard/index', [
            'incomes' => $incomes,
            'expenses' => $expenses,
            'categories' => $categories
        ]);
    }
}
