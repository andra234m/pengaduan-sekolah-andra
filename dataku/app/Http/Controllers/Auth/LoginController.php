<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;

// Group routes yang membutuhkan autentikasi
Route::middleware(['auth'])->group(function () {

    // Resource controller untuk guru
    Route::resource('guru', GuruController::class);

});


// Contoh method AuthenticatedSessionController
protected function authenticated(Request $request, $user)
{
    switch ($user->role) {
        case 'superadmin':
        case 'kepsek':
        case 'guru':
            return redirect()->route('dashboard');
        default:
            return redirect('/'); 
    }
}
