<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Tag;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view-any', Product::class);

        // جلب المنتجات مع التصنيفات والمتاجر
        $products = Product::with(['category', 'store'])->paginate(10);

        return view('dashboard.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $this->authorize('create', Product::class);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $this->authorize('create', Product::class);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
          $product = Product::findorFail($id);
          $this->authorize('view', $product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
          $product = Product::findOrFail($id);
          $this->authorize('update', $product);

        $tags = implode( ',', $product->tags()->pluck('name')->toArray());

        return view('dashboard.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {

           $this->authorize('update', $product );

        $product->update($request->except('tags') );
      

        $tags = json_decode( ',', $request->post('tags'));
        $tag_ids = [];

        $saved_tags = Tag::all();

        foreach ($tags as $item){
            $slug = Str::slug($item);
            $tag = $saved_tags->where('slug', $slug)->first();
            if (!$tag) {
                $tag = new Tag();
                $tag->name = $item;
                $tag->slug = $slug;
                $tag->save();
                
            }
            $tag_ids[] = $tag->id;
        }
        $product->tags()->sync($tag_ids);

        return redirect()->route('dashboard.products.index')
        ->with('success', 'Product updated');

        
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::finOrFail($id);
           $this->authorize('delete', $product );

    }
}
