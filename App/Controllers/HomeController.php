<?php
namespace App\Controllers;

class HomeController
{
    public function index(): void
    {
        header('Location: /web-4-heros/login');
        exit;
    }
}
