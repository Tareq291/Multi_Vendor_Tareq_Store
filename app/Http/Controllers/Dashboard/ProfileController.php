<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use Symfony\Component\Intl\Countries;
use Symfony\Component\Intl\Languages;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        return view('dashboard.profile.edit', [
            'user' => $user,
            'countries' => Countries::getNames('ar'), // ['US' => 'United States', ...]
            'locals' => Languages::getNames('ar'),   // ['en' => 'English', ...]
        ]);
    }
public function update(Request $request)
{
    $user = $request->user();

    // تحقق من صحة البيانات
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name'  => 'required|string|max:255',
        'birthday'   => 'nullable|date',
        'gender'     => 'nullable|string|max:20',
        'street_address' => 'nullable|string|max:255',
        'city'       => 'nullable|string|max:50',
        'state'      => 'nullable|string|max:50',
        'postal_code'=> 'nullable|string|max:20',
        'country'    => 'nullable|string|max:50',
        'local'      => 'required|string|max:50',
    ]);

    
     $user = $request->user();

     $user->profile->fill( $request->all())->save();

    return redirect()->route('dashboard.profile.edit')
                     ->with('success', 'Profile updated successfully!');
}

}
