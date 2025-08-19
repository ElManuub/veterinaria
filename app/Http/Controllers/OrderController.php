<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function crearOrden(Request $request)
    {
        
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        //
    }


    public function getBoughtCategories($id)
    {
        $categories = DB::table('customers as c')
            ->join('orders as o', 'c.id', '=', 'o.id_customer')
            ->join('order_details as od', 'o.id', '=', 'od.id_order')
            ->join('products as p', 'od.id_product', '=', 'p.id')
            ->join('categories as ca', 'ca.id', '=', 'p.id_category')
            ->where('c.id', $id)
            ->pluck('ca.id');

        return $categories;
        
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request)
        {
    }

    /*
    select c.categorie_name 
    from customers as c 
    inner join orders as o 
    on c.id = o.id_customer
    inner join order_details as od
    on o.id = od.id_order
    inner join products as p
    on od.id_product = p.id
    inner join categories as ca
    on ca.id = p.id_category
    where c.id = 1;
    */
}
