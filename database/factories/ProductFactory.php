<?php

namespace Database\Factories;

use App\Models\Store;
use App\Models\category;
use App\Models\store as ModelsStore;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Session\Store as SessionStore;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\HttpCache\Store as HttpCacheStore;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
         $name = $this->faker->productName;
        return [
          
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(15),
            'image' => $this->faker->imageUrl(600,600),
            'price' => $this->faker->randomFloat(1,1,999),
             'compare_price' => $this->faker->randomFloat(1,500,999),
             'category_id' => Category::factory(),
               'status' => 'active',

             'store_id' => Store::factory(),
            



         
        ];
    }
}
