@extends('layouts.dashboard')

@section('title', 'Edit Profile')

@section('breadcrumb')
@parent
<li class="breadcrumb-item active">Edit Profile</li>
@endsection

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Profile</h5>
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('dashboard.profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                @php
                    use Symfony\Component\Intl\Countries;
                    use Symfony\Component\Intl\Languages;

                    $profile = $user->profile ?? (object)[
                        'first_name' => '',
                        'last_name'  => '',
                        'birthday'   => '',
                        'gender'     => '',
                        'street_address' => '',
                        'city'       => '',
                        'state'      => '',
                        'postal_code'=> '',
                        'country'    => 'US', // قيمة افتراضية
                        'local'      => 'en', // قيمة افتراضية
                    ];

                    $countries = Countries::getNames('en');
                    $locals = Languages::getNames('en');
                @endphp

                <div class="row mb-3">
                    <div class="col-md-6">
                        <x-form.input name="first_name" label="First Name" :value="$profile->first_name" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input name="last_name" label="Last Name" :value="$profile->last_name" />
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <x-form.input type="date" name="birthday" label="Birthday" :value="$profile->birthday" />
                    </div>

                    <div class="col-md-4">
                        <label for="gender" class="form-label">Gender</label>
                        <select name="gender" id="gender" class="form-select {{ $errors->has('gender') ? 'is-invalid' : '' }}">
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender', $profile->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $profile->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="country" class="form-label">Country</label>
                        <select name="country" id="country" class="form-select {{ $errors->has('country') ? 'is-invalid' : '' }}">
                            @foreach($countries as $code => $name)
                                <option value="{{ $code }}" {{ old('country', $profile->country) == $code ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                        @error('country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <x-form.input name="city" label="City" :value="$profile->city" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input name="state" label="State" :value="$profile->state" />
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <x-form.input name="street_address" label="Street Address" :value="$profile->street_address" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input name="postal_code" label="Postal Code" :value="$profile->postal_code" />
                    </div>
                </div>

                <div class="mb-3">
                    <label for="local" class="form-label">Local</label>
                    <select name="local" id="local" class="form-select {{ $errors->has('local') ? 'is-invalid' : '' }}">
                        @foreach($locals as $code => $name)
                            <option value="{{ $code }}" {{ old('local', $profile->local) == $code ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                    @error('local')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>

        </div>
    </div>
</div>
@endsection
