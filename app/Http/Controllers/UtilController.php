<?php

namespace App\Http\Controllers;

class UtilController extends Controller
{
    public function home()
    {
        $className = 'TPSI';

        $courseInfo = [' classesNr' => 2, 'hrs' => ' 1500', 'responsable' => 'dra Anabela'];
        $morada = [' name' => 'cesae', 'adress' => 'cesae1', 'email' => 'cesae2'];

        //   var_dump($courseInfo);
        // dd($courseInfo);

        return view('utils.home', compact('className', 'courseInfo', 'morada'));
    }

    public function fallback()
    {
        return view('utils.fallback');
    }
}
