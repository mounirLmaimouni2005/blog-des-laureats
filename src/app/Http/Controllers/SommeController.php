<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SommeController extends Controller
{
     public function calcul($x , $y){
        $result = $x + $y;
         return view(' somme ',compact('result','x' , 'y'));
     }
}
