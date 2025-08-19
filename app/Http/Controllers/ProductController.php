<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Helpers\CircularList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ProductController extends Controller
{
    public function index()
    {
        if (auth()->check())
        {
            $circularList = new CircularList();
            $circularList->fillList();
            $products = $circularList->getProducts();
            
            $allProducts = Product::all();
        }   
        else
        {
            $allProducts = null;
            $products = Product::all();
        }
        return view('welcome', ['products' => $products, 'allProducts' => $allProducts]);
    }

    public function getAll()
    {
        return Product::all();
    }


    public function description(Request $request)
    {

        $products = $request->all();
        $allProducts = Product::take(20)->get();//20 productos para los productos relacionados
        //dd($products);
        return view('store/description', ['products' => $products, 'allProducts' => $allProducts]);
    }

    public function getProductByCategory($categoryId)
    {   
        $products = Product::where('id_category', $categoryId)->get();

        return $products;
    }

    public function getCategoriesProductsJson()
    {
        $categoryController = new CategorieController();

        $categoriesArray = $categoryController->getAll();
        $subCategoriesArray = $categoryController->getAll();

        foreach($categoriesArray as $category->id)
        {
            foreach($subCategoriesArray as $subCategory->sub_category)
            {   
                if ($category == $subCategory)
                {
                    unset($categoriesArray[$category]);
                }
            }
        }

        $emptyArray = (object) [];

        
        foreach($categoriesArray as $category)
        {   
            $jsonProducts->$category->id = $category;
        }
        $jsonProducts = json_encode($emptyArray);
    }

    public function checkSubCategories($categorie){
        if ($categorie == null)
        {
            return;
        }
    }



}
