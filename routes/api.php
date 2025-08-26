<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('web')->post('/login', function(Request $request) {
    $credentials = $request->only('email', 'password');
    Log::info('Tentative de connexion', $credentials);

    $user = \App\Models\User::where('email', $credentials['email'])->first();
    if (!$user) {
    Log::warning('Utilisateur non trouvé', ['email' => $credentials['email']]);
        return response()->json(['message' => 'Utilisateur non trouvé'], 401);
    }
    Log::info('Utilisateur trouvé', ['email' => $user->email, 'hash' => $user->password]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
    Log::info('Connexion réussie', ['email' => $credentials['email']]);
        return response()->json(['message' => 'Connexion réussie']);
    } else {
    Log::warning('Echec Auth::attempt', ['email' => $credentials['email']]);
    }

    return response()->json(['message' => 'Erreur de connexion'], 401);
});
