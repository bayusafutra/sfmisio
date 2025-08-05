<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function index_dashboard(): string
    {
        return view('dashboard');
    }

    public function index_survey_hje(): string
    {
        return view('survey_hje');
    }

    public function list_brand(): string
    {
        return view('list_brand');
    }

    public function list_outlet(): string
    {
        return view('list_outlet');
    }
}
