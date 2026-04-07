<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show()
    {
    return view('post.show', [
        'title' => 'kalmar',
        'name' => 'igor',
        'surname' => 'kavmarov'
]);
    }

}
