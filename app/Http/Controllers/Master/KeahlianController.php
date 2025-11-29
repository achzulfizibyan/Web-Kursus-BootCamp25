<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Keahlian;

class KeahlianController extends Controller
{
    public function getAll()
    {
        return Keahlian::all();
    }
}