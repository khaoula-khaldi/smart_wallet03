<?php

class App {

    public function __construct() {

        $page = $_GET['url'] ?? 'dashboard';

        switch ($page) {

            case 'dashboard':
                require_once __DIR__ . '/../controllers/DashboardController.php';
                $controller = new DashboardController();
                $controller->index();
                break;

            case 'income':
                require_once __DIR__ . '/../controllers/IncomeController.php';
                $controller = new IncomeController();
                $controller->index();
                break;

            case 'expense':
                require_once __DIR__ . '/../controllers/ExpenseController.php';
                $controller = new ExpenseController();
                $controller->index();
                break;

            case 'login':
                require_once __DIR__ . '/../controllers/AuthController.php';
                $controller = new AuthController();
                $controller->login();
                break;

            default:
                echo "404 - Page not found";
        }
    }
}
