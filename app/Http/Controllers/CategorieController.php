<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;
use Illuminate\Support\Facades\DB;

class CategorieController extends Controller
{
    public function getAll()
    {
        $categories = Categorie::all();
        return $categories;
    }

    public function getById($id)
    {
        return Categorie::find($id);
    }



}
