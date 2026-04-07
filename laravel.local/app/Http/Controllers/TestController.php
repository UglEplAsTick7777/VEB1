<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function show()
    {
        return view('test', ['arr' => [52, 777], 'isAuth' => true, 'num' => 1]);

    }
}
