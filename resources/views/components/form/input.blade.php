@props([
    'type' => 'text',
    'name',
    'value' => '',
    'label' => false
])

@if($label)
    <label for="{{ $name }}">{{ $label }}</label>
@endif

<input type="{{ $type }}"
       name="{{ $name }}"
       id="{{ $name }}"
       value="{{ old($name, $value) }}"
       {{ $attributes->class([
           $type === 'file' ? '' : 'form-control', // لا تضيف form-control للملفات
           'is-invalid' => $errors->has($name)
       ]) }}
       @if($type !== 'file')
           placeholder="Enter {{ $label ?? $name }}"
       @endif
>

@error($name)
<div class="invalid-feedback">
    {{ $message }}
</div>
@enderror