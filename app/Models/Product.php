<?php

namespace App\Models;

class Product
{
   public static function all()
   {
      return [
         ['id' => 1, 'name' => 'Bananas', 'price' => 50],
         ['id' => 2, 'name' => 'Orange juice', 'price' => 120],
         ['id' => 3, 'name' => 'Ice cream', 'price' => 30],
         ['id' => 4, 'name' => 'Milk', 'price' => 40],
         ['id' => 5, 'name' => 'Eggs', 'price' => 100],
      ];
   }

   public static function find($id)
   {
      $products = self::all();

      foreach ($products as $product) {
         if ($product['id'] == $id) {
            return $product;
         }
      }

      return null;
   }
}
