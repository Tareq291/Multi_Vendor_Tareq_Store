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
    <label class="form-label">Product Name</label>
    <x-form.input class="form-control form-control-lg" rule="input" name="name" :value="$product->name" />
</div>

<div class="mb-3">
    <label class="form-label">Category</label>
    <select name="parent_id" class="form-select">
        <option value="">Primary product</option>
        @foreach(App\Models\Category::all() as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $product->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <x-form.textarea name="description" rows="3"
              placeholder="Enter description" :value="$product->description" />
</div>

<div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-control mb-2" accept="image/*" id="imageInput">
    @if ($product->image)
        <div class="mt-2">
            <img src="{{ asset('storage/' . $product->image) }}" alt="" class="img-thumbnail" style="height:80px;">
        </div>
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Price</label>
    <input type="number" name="price" class="form-control" step="0.01"
           value="{{ old('price', $product->price) }}" placeholder="Enter price">
</div>

<div class="mb-3">
    <label class="form-label">Compare Price</label>
    <input type="number" name="compare_price" class="form-control" step="0.01"
           value="{{ old('compare_price', $product->compare_price) }}" placeholder="Enter compare price">
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        <option value="active" @selected(old('status', $product->status) == 'active')>Active</option>
        <option value="draft" @selected(old('status', $product->status) == 'draft')>Draft</option>
        <option value="archived" @selected(old('status', $product->status) == 'archived')>Archived</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Tags </label>
    <input type="text" name="tags" :value="$tags"  class="form-control"
           
           placeholder="Enter tags separated by commas">
</div>

<div class="text-end mt-4">
    <button type="submit" class="btn btn-primary px-4">
        {{ isset($product->id) ? 'Update' : 'Save' }}
    </button>
</div>

@push('styles')
<link href="{{ asset('css/tagify.css') }}" rel="stylesheet" type="text/css" />
@endpush

@push('scripts')
<script src="{{ asset('js/tagify.min.js') }}"></script>
<script src="{{ asset('js/tagify.polyfills.min.js') }}"></script>
<script>
      var inputElm = document.querySelector('[name=tags'),
    tagify = new Tagify (inputElm);
    
</script>
   
@endpush