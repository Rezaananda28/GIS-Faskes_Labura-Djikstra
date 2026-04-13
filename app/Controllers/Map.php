<?php

namespace App\Controllers;

class Map extends BaseController
{
    public function index()
    {
        // load view peta
        return view('map/index');
    }
}
