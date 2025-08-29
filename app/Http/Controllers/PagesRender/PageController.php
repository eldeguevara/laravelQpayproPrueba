<?php

namespace App\Http\Controllers\PagesRender;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{

    public function renderIndex()
    {
        return view('landing-page');
    }

    public function renderFormularioDonaciones()
    {
        return view('formulario-donaciones');
    }

    public function renderLogin()
    {
        return view('login');
    }

    public function renderDashboard()
    {
        return view('dashboard');
    }

}
