<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show()
    {
        return "bebra";
    }
    public function all()
    {
        return "igra v kalmara";
    }
        public function name($name)
    {
        return "name neki " . $name;
    }
            public function city($name)
    {
        $posts = [
    'user1' => 'новосиб',
    'user2' => 'вихоревка',
    'user4' => 'великие луки',
                ];
                return $posts[$name];

    }
    

}
