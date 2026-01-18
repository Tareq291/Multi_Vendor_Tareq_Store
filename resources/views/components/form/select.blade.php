<select name="{{ $name }}" {{ $attributes->merge(['class' => 'form-select']) }}>
    @foreach($options as $value => $label)
        <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>
            {{ $label }}
        </option>
    @endforeach
</select>