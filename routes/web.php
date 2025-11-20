<?php


use Illuminate\Support\Facades\Route;

/**  Admin Panel Controllers  **/
use App\Http\Controllers\Admin\Dashboard\AdminController;

/**  All Broker Controller   **/
use App\Http\Controllers\Admin\Broker\BrokerController;
use App\Http\Controllers\Admin\Broker\BrokerCategoryController;
use App\Http\Controllers\Admin\Broker\BrokerReviewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';


/**  Admin Panel Routes  **/


    /**  Using Dahboard Prfix for Admin Panel Routes  **/

Route::prefix('admin')->group(function () {


        /** Calling Admin Login Route **/
    Route::match(['get','post'],'/',[AdminController::class,'adminLogin']);
    // Admin Login Middleware
    Route::group(['middleware'=>['admin']],function (){

        Route::controller(AdminController::class)->group(
            function () {
                /** Calling Dashboard Route **/
                Route::get('/dashboard','dashboard');
                Route::get('admins','index')->name('admins');

                /** Calling Admin Logout Route **/
                Route::get('/admin-logout','logout');

                Route::match(['get','post'],'/storeadmin','storeAdmin')->name('storeadmin');
                Route::match(['get','post'],'/updateadmin','updateAdmin')->name('updateadmin');
            }
        );


        /**  Creating Broker Module **/

        /** Broker Category Routes **/
        Route::controller(BrokerCategoryController::class)->group(
            function()
            {
                Route::get('/broker-category-list','index')->name('broker-category-list');
                Route::get('/broker-category-add','create')->name('broker-category-create');
                Route::post('/broker-category-store','store')->name('broker-category-store');
                Route::get('/broker-category-edit/{slug}','edit')->name('broker-category-edit');
                Route::put('/broker-category-update/{slug}','update')->name('broker-category-update');
                Route::get('/broker-category-delete/{slug}','delete')->name('broker-category-delete');

            }
        );

        /**    Add Broker Routes    **/
        Route::controller(BrokerController::class)->group(
            function()
            {
                Route::get('/broker','index');
                Route::get('/add-broker','create');
                Route::post('/add-broker-store','store');
                Route::get('broker-details/{slug}','show');
                Route::get('broker-edit/{slug}','edit');
                Route::get('broker-active/{slug}','active');
                Route::get('broker-publish/{slug}','publish');
            }
        );


        /**  Broker Review Routes  **/

        Route::controller(BrokerReviewController::class)->group(
            function()
            {
                Route::get('/broker-reviews','index');
                Route::get('/add-broker-reviews','create');
                Route::post('/broker-review-store','store');
                Route::get('broker-review-edit/{slug}','edit');
                Route::post('/image_upload','upload');
            }
        );

    });



});
