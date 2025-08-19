<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{

    public function index()
    {
        // Obtener las compras realizadas por el usuario autenticado
        $compras = Order::where('id_customer', Auth::id())->get();

        return view('/lista_productos', compact('compras'));
    }
    public function getRecomendedProducts(Request $id)
    {

        $categories = DB::table('customers as c')
            ->join('orders as o', 'c.id', '=', 'o.id_customer')
            ->join('order_details as od', 'o.id', '=', 'od.id_order')
            ->join('products as p', 'od.id_product', '=', 'p.id')
            ->join('categories as ca', 'ca.id', '=', 'p.id_category')
            ->where('c.id', $id)
            ->select('ca.categorie_name')
            ->get();

        $categoriesArray = $categories->pluck('categorie_name')->toArray();

        return response()->json($categoriesArray);
    }
}
