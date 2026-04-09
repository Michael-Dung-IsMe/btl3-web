<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function __construct()
    {
        $this->requireAuth();
    }

    public function index()
    {
        $this->render('home/index', [
            'title'       => 'Dashboard',
            'currentUser' => $this->currentUser(),
        ]);
    }
}
