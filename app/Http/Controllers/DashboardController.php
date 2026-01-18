<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth'])->only('index');
    }
    
    
    //Actions
    public function index()
    {
       // $user = Auth::user();
        //dd($user);
      
//return respose: view, json, redirect, file
return view('dashboard.index');
       


        
     
    }
}
