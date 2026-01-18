

 @if($errors->any())
 <div class="alert alert-danger">
    <h3>Error Occured!</h3>
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error}}</li>
        @endforeach
    </ul>
 </div>
 @endif

<div class="mb-3">
    <label class="form-label">Category Name</label>

   <x-form.input class="form-control-lg" rule="input" name="name" :value="$category->name" />

</div>

<div class="mb-3">
    <label class="form-label">Category Parent</label>
    <select name="parent_id" class="form-select">
        <option value="">Primary Category</option>
        @foreach($parents as $parent)
            <option value="{{ $parent->id }}"
                @selected(old('parent_id' ,$category->name) == $parent->id)>
                {{ $parent->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <x-form.textarea name="description" rows="3"
              placeholder="Enter description" :value="$category->description" />
</div>

<div class="mb-3">
    <x-form.label id="image">Image</x-form.label>
    <input type="file" name="image" style="display:block; width:100%;">
   <x-form.input type="file" name="image" enctype= "multipart/form-data" accept="image/*" />
    @if ($category->image)
    <img src="{{ asset('storage/' . $category->image) }}" alt="" height="60">
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Status</label>

    <x-form.radio name="status" :checked="$category->status" :options="[ 'active' => 'Active',
     'archived' => 'Archived' ]" />
   
    </div>
</div>

<div class="text-end">
    <button type="submit" class="btn btn-primary px-4">
        {{ isset($category->id) ? 'Update' : 'Save' }}
    </button>
</div>