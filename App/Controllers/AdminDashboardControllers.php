<?php
namespace App\Controllers;

use App\Core\View;

class AdminDashboardControllers
{
    public function index(): string
    {
        return View::render('pages/AdminDashboard', [
            'title' => 'Dashboard'
        ]);
    }
}
