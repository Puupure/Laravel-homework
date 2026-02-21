<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
   public function home()
   {
      return view('home');
   }

   public function products()
   {
      $products = Product::all();

      return view('products', [
         'products' => $products
      ]);
   }

   public function product(Request $request)
   {
      $id = $request->id;

      $product = Product::find($id);

      return view('product', [
         'product' => $product
      ]);
   }

   public function form()
   {
      return view('form');
   }

   public function save(Request $request)
   {
      $name = $request->name;

      return view('form-result', [
         'name' => $name
      ]);
   }
}
