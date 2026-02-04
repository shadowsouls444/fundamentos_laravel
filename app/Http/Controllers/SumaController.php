<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SumaController extends Controller
{

   public function index(){
      return view('suma', ['res' => null]);
   }

   public function suma(Request $request){
    $num1 = $request->input('num1');
    $num2 = $request->input('num2');
    $resultado = $num1 + $num2;

    // Invoca a la vista y luego pasa un valor
    // Variable suma va a ser igual a el valor resultado
    // envía una variable llamada $suma a la vista
    return view('suma', ['suma' => $resultado]); 
   }

}
