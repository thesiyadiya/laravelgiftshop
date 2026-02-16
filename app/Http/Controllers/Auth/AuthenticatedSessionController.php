<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create() {
        return view('login'); // તમારું login.blade.php
    }

    public function store(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
    
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // intended() કાઢી નાખો, કારણ કે તે જૂના (wishlist-count) પેજ પર લઈ જઈ શકે છે
            return redirect('/'); 
        }
    
        return back()->withErrors(['email' => 'ઈમેલ અથવા પાસવર્ડ ખોટો છે.']);
    }

    public function destroy(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}