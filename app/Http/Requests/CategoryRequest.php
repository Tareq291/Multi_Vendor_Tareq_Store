<?php

namespace App\Http\Requests;

use App\Models\category;
use App\Rules\Filter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class CategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    
    /**
     * Get the validation rules that applyto  the request.
     *
     * @return array<string, mixed>
     */

    public function authorize() 
    {
        if ($this->route('category')) {

            return Gate::allows('categories.update');

        }
        return Gate::allows('categories.create');
    }

    public function rules()
    {
        $id = $this->route('id');
        return category::rules($id);
    }
    public function messages()
    {
        return[
        'name.unique'=> 'This name is already exists',
        ];
    }
}

