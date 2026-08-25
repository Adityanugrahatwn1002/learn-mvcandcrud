use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard'); // Mengarahkan ke file dashboard.blade.php
});
