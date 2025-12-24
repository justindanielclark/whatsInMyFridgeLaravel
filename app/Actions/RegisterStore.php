<?php

namespace App\Actions;

use App\Models\Store;
use App\Models\Category;
use App\Models\ProductType;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Role;
use App\Enums\Role as ERole;
use Illuminate\Support\Facades\DB;
use Database\Seeders\Data\Categories\CategoriesData;

class RegisterStore
{
  public static function handle(User $user): Store
  {
    return DB::transaction(function () use ($user) {

      $adminRole = Role::getByName(ERole::ADMIN->value);

      $store = Store::firstOrCreate([
        'owner_id' => $user->id,
        'name' => "{$user->name}'s Fridge",
      ]);

      Subscription::firstOrCreate([
        "store_id" => $store->id,
        "user_id" => $user->id,
        "role_id" => $adminRole->id,
      ]);

      $categoryData = CategoriesData::get();

      foreach ($categoryData as $categoryName => $subCategories) {

        $category = Category::firstOrCreate([
          "name" => $categoryName,
          "store_id" => $store->id,
        ]);

        foreach ($subCategories as $subCategoryName) {
          ProductType::firstOrCreate([
            "name" => $subCategoryName,
            "category_id" => $category->id,
            "store_id" => $store->id,
          ]);
        }
      }

      return $store;
    });
  }
}
