<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function index_survey_hje(): string
    {
        return view('survey_hje');
    }
}
