<?php

namespace App\Models;

use App\Rules\Filter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\Rule as ValidationRule;

class category extends Model
{
    use HasFactory;
    use SoftDeletes;
    const DELETED_AT = 'deleted_at';
    protected $fillable = [
        'name',
        'parent_id',
        'description',
        'image',
        'status',
        'slug',
    ];
    public function products() {
        return $this->hasMany(Product::class, 'category_id', 'id');
     
    }

    public function parent(){
        return $this->belongsTo(Category::class, 'parent_id', 'id')
          ->withDefault([
            'name' => '-'
        ]);


    }

    public function store() {
    return $this->belongsTo(Store::class, 'store_id', 'id')
        ->withDefault([
            'name' => '-'
        ]);
}


    public function children(){
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }


    public function scopeActive(Builder $builder)
    {
        $builder->where('status', '=', 'active' );
    }


    public function scopeFilter(Builder $builder , $filters)
    {
        $builder->when($filter['name'] ?? false, function($builder, $value){
             $builder->where('categories.name', 'LIKE', "%{$value}%");

        });
        $builder->when($filter['status'] ?? false, function($builder, $value){
             $builder->where('categories.status', '=', $value );

        });

 }



    //protected $guarded = []
    public static function rules($id = 0)
    {
        return [

            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('categories', 'name')->ignore($id),
              /*  function ($attribute, $value, $fail) {
                    if (strtolower($value) === 'laravel') {
                        $fail('This name is forbidden!');
                    }
                },*/
                new Filter(['laravel','php','html']),
            ],

            'parent_id' => [
                'nullable',
                'int',
                'exists:categories,id'
            ],
            'image' => [
                'image',
                'max:1048576',
                'dimensions:min_width=100,min_height=100',

            ],
            'status' => 'in:active,archived',

        ];
    }
}
