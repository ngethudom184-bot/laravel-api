<?php
use App\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Route;

    Route::get('/users', function () {
        return response()->json([
            'users' => [
                ['id' => 1, 'name' => 'Davith'],
                ['id' => 2, 'name' => 'Hong'],
            ],
        ]);
    });
    Route::controller(BrandController::class)->group(function () {
        Route::get('/', 'index')->name('index.get');
        Route::post('/create', 'store')->name('brands.store');
        Route::get('/{id}', 'show')->name('brands.show');
        Route::put('/update/{id}', 'update')->name('brands.update');
        Route::delete('/delete/{id}', 'destroy')->name('brands.destroy');
    });
?>