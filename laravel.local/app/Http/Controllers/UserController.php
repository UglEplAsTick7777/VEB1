<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show()
    {
    return view('post.show', [
        'title' => 'Ogurec',
        'name' => 'Durak',
        'surname' => 'Lollol'
]);
    }
        public function m1()
    {
    return view('post.m1');
    }
            public function m2()
    {
    return view('post.m2');
    }
    public function m3()
    {
    return view('post.m3');
    }
}