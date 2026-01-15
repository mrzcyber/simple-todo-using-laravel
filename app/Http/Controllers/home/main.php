<?php

namespace App\Http\Controllers\home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class main extends Controller
{
    public function index()
    {
        $nama = 'yanto';
        $data=['nama'=>$nama];

        return view('home.page',$data);
    }
}
