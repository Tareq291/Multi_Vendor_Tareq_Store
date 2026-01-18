<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\category;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()

    {  
      if (!Gate::allows('categories.view')) {
        abort(403);
      }


        $request = request();

        //SELET a.*, b.name as parent_name FROM categories as a
        //LEFT JOIN categories as b b.id = a.parent_id
     
        $categories = Category::with('parent')       
        /*leftjoin('categories as parents','parents.id', '=', 'categories.parent_id')
        ->select([
            'categories.*',
            'parents.name as parent_name'
        ])*/
        //->select('categories.*')
        //->selectRaw('(SELECT COUNT(*) FROM products WHERE Category_id = categories.id) as products_count')
        ->withCount([
          'products as products_number' => function($query){
            $query->where('status', '=', 'active');
          }
        ])
        ->filter($request->query())
        ->orderBy('categories.name', 'ASC')
        ->paginate(); //Return Collection object
       // $categories = Category::status('active')->paginate();
        return view('dashboard.categories.index' , compact('categories'));
    
    }
   

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        if (Gate::denies('categories.create')) {
        abort(403);
      }

        $parents = Category::all();
        $category = new category();
     
         return view('dashboard.categories.create', compact('category','parents'));        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
     Gate::authorize('categories.create');


       $clean_data =  $request->validate(Category::rules(), [
            'name.required'=> 'This field (:attribute) is required',
            'name.unique'=> 'This is name already exists',
        ]);
       
        $request->merge([
            'slug' => Str::slug($request->post('name'))
        ]);


        $data = $request->except('image');
   
    

        $data['image'] = $this->uploadImage($request);
   
   
        //
        //$request->name;
        //Mass assignment
      $category = Category::create($data);
  
        //PRG
        return Redirect::route('dashboard.categories.index')
        ->with('succes', 'Category created!');  // flash message
    
}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 

public function show(Category $category)
{
    if (Gate::denies('categories.view')) {
        abort(403);
      }
    // جلب المنتجات المرتبطة بالصنف مع المتجر والصنف
    $products = $category->products()
                         ->with('store', 'category')
                         ->get()
                         ->map(function($product){
                             // إذا كان العمود status فارغ، نضع 'active'
                             $product->status = $product->status ?? 'active';
                             return $product;
                         });

    // إرسال البيانات إلى الـ view
    return view('dashboard.categories.show', [
        'category' => $category,
        'products' => $products
    ]);
}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    { 
      Gate::authorize('categories.update');
      
      try {
        //code...
        
       $category =  category::findOrFail($id);


    } catch (Exception $e) {
        //throw $th;
        return redirect()->route('dashboard.categories.index')
        ->with('info', 'Record not found!');
    }
     

       //select * from categories where id <> $id AND (parent_id Is NULL OR parent_id <> $id)

       $parents = Category::where('id' , '<>' , $id)
       ->where(function($query) use ($id){

        $query  ->whereNull('parent_id')->orwhere('parent_id', '<>', $id);


 })
     ->get();

       return view('dashboard.categories.edit', compact('category' , 'parents'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryRequest $request, $id)

{  
     
    //dd(auth()->user());

      // $request->validate(Category::rules($id));
              
    $category = Category::findOrFail($id);
      // حفظ المسار القديم قبل التحديث
        $old_image = $category->image;

    // نسخ كل البيانات ما عدا الصورة
    $data = $request->except('image');
    $new_image = $this->uploadImage($request);
    if ($new_image) {
         $data['image'] = $new_image;

    }
      

  

        // حذف الصورة القديمة بعد حفظ الجديدة
        if ($old_image && $new_image) {
            dd($data['image']);
            Storage::disk('public')->delete($old_image);
        }
  

    // تحديث باقي البيانات
    $category->update($data);

    return redirect()->route('dashboard.categories.index')
        ->with('success', 'Category updated successfully!');
}
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
      Gate::authorize('categories.delete');
      
    $category = Category::findOrFail($id);
    $category->delete();
    if ($category->image){
        Storage::disk('public')->delete($category->image);
    }
   // Category::destroy($id);
   // Category::where('id', '=', $id)->delete();
     return redirect()->route('dashboard.categories.index')->with('success', 'Category deleted successfully!');
    }


    protected function uploadImage(Request $request)
    {

      if (!$request->hasFile('image')) {
        return null;
    }
        $file = $request->file('image'); //uploaded file object
      $path =   $file->store('uploads',[
        'disk'=>'public'
      ]);
    return$path;
      }



      public function trash(){
        $categories = Category::onlyTrashed()->paginate();
        return view('dashboard.categories.trash', compact('categories'));

      }

      public function restore(Request $request, $id){

        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('dashboard.categories.trash')
        ->with('success', 'Category restored!');


      }

   
      public function forceDelete( $id){

        $category = Category::onlyTrashed()->findOrFail($id);
        $category->forceDelete();

        if ($category->image){
            Storage::disk('public')->delete($category->image);
        }

         return redirect()->route('dashboard.categories.trash')
        ->with('success', 'Category deleted forever!');


      }

   

    
}
