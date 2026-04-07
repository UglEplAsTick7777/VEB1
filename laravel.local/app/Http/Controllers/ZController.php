<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ZController extends Controller
{
    public function show()
    {  
$links = [
[
'text' => 'text1',
'href' => 'href1',
],
[
'text' => 'text2',
'href' => 'href2',
],
[
'text' => 'text3',
'href' => 'href3',
]
];
return view('z1', ['links' => $links]);
}




public function show2()
{
$number = [1];
$users = [
[
'name' => 'user1',
'surname' => 'surname1',
'salary' => 1000,
],
[
'name' => 'user2',
'surname' => 'surname2',
'salary' => 2000,
],
[
'name' => 'user3',
'surname' => 'surname3',
'salary' => 3000,
],
[
'name' => 'user4',
'surname' => 'surname4',
'salary' => 4000,
],
[
'name' => 'user5',
'surname' => 'surname5',
'salary' => 5000,
],
];
return view('z3',['users' => $users]);
}
public function show3()
    {
        $users = [ 
            [ 'name' => 'user1', 'surname' => 'surname1', 'banned' => true, ], 
            [ 'name' => 'user2', 'surname' => 'surname2', 'banned' => false, ], 
            [ 'name' => 'user3', 'surname' => 'surname3', 'banned' => true, ], 
            [ 'name' => 'user4', 'surname' => 'surname4', 'banned' => false, ], 
            [ 'name' => 'user5', 'surname' => 'surname5', 'banned' => false, ], 
            ];

        return view('z3', ['users' => $users]);
    }

public function show4()
{
$massiv = 
['один','два','десять','писятдва'];
$data = ['раз','два','пять'];
$days = range(1, 30);
$currentDay = 8;

return view('z4',['massiv' => $massiv, 'data' => $data, 'days' => $days, 'currentDay' => $currentDay]);
}
}
