<?php
namespace App\core;

class Controller {
    protected function view(string $view, array $data = []) {
        extract($data);
        require_once __DIR__ . '/../views/' . $view . '.php';
    }

    protected function model(string $model) {
        require_once __DIR__ . '/../models/' . $model . '.php';
        return new $model();
    }

    protected function redirect(string $url) {
        header("Location: $url");
        exit;
    }
}
