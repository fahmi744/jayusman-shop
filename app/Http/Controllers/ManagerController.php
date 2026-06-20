<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function dashboard()
    {
        return view('manager.dashboard');
    }

    public function transactions()
    {
        return view('manager.transactions');
    }

    public function stocks()
    {
        return view('manager.stocks');
    }

    public function employees()
    {
        return view('manager.employees');
    }

    public function reports()
    {
        return view('manager.reports');
    }
}