<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['middleware' => 'maintenance'], function () {

    // Common Contnet SECTION
    Route::post('/home', 'API\Front\CommonContentController@index');

    Route::get('/currencies', 'API\Front\CommonContentController@currencies');

    // LANGUAGES SECTION
    Route::get('/languages', 'API\Front\LanguageController@get_languages');

    // CATEGORY SECTION
    Route::post('category_detail', 'API\Front\CommonContentController@category_details');

    // ORDER SECTION
    Route::prefix('order')->group(function () {

        Route::post('/get_by_user', 'API\Front\OrderController@get_orders_by_user_id');

        Route::post('/track', 'API\Front\OrderController@track_order');

        Route::post('/checkout', 'API\Front\CheckoutController@checkoutOrder');

        Route::post('/cancel', 'API\Front\OrderController@cancel_order_by_id');
    });

    // PRODCT SECTION
    Route::prefix('product')->group(function () {

        Route::post('/detail', 'API\Front\ProductController@product_details');

        Route::post('/search', 'API\Front\ProductController@search_product');

        Route::post('/filter', 'API\Front\ProductController@productWithFilter');

        Route::post('/get_by_vendor', 'API\Front\ProductController@products_by_vendor_id');

        Route::post('/flash_deals', 'API\Front\ProductController@get_flash_deals');

        Route::post('/get_wishlist', 'API\Front\ProductController@getWishlist');

        Route::post('/add_wishlist', 'API\Front\ProductController@addWishlist');

        Route::post('/remove_wishlist', 'API\Front\ProductController@removeWishlist');

        Route::get('/related/{slug}', 'API\Front\ProductController@related_product');

        Route::get('/reviews/{id}', 'API\Front\ProductController@product_reviews');

        Route::post('/item/review_by_user', 'API\Front\ProductController@getReviewProductByUser');

        Route::post('/item/review', 'API\Front\ProductController@addReviewProduct');

        Route::post('/item/edit_review', 'API\Front\ProductController@editReviewProduct');

        Route::post('/item/remove_review', 'API\Front\ProductController@removeReviewProduct');
    });

    // VENDOR SECTION
    Route::prefix('vendor')->group(function () {

        Route::post('/vendors', 'API\Front\CommonContentController@vendors');

        Route::post('/vendor_detail', 'API\Front\CommonContentController@vendor_details');
    });

    // USER SECTION
    Route::prefix('user')->group(function () {

        // User Login

        // User Register

        // User Forgot
        Route::post('/forgot', 'API\User\ForgotController@forgot');

        // User reset password
        Route::post('/reset_password', 'API\User\ResetPasswordController@update_password');

        Route::post('/update_profile', 'API\User\UserController@profileupdate');

        // Route::prefix('address')->group(function () {

        //     Route::get('/kinds', 'API\User\UserAddressesController@get_kinds');

        //     Route::get('/get', 'API\User\UserAddressesController@get_my_address');

        //     Route::post('/add', 'API\User\UserAddressesController@add_address');

        //     Route::post('/edit', 'API\User\UserAddressesController@edit_address');

        //     Route::post('/remove', 'API\User\UserAddressesController@remove_address');

        // });

    });
});


Route::group(['prefix' => 'user', 'middleware' => 'api'], function () {
    Route::post('/login', 'API\User\LoginController@login');
    Route::post('/register', 'API\User\RegisterController@register');
    Route::get('/categories', 'API\Front\CommonContentController@categories');
    Route::get('/categories_with_subs_products', 'API\Front\CommonContentController@CategoriesWithSubwithProduct');
    Route::get('/subcategories/{id}', 'API\Front\CommonContentController@subcategories');
    Route::get('/childcategories/{id}', 'API\Front\CommonContentController@childcategories');
    Route::get('/getProducts', 'API\Front\ProductController@getProducts');
    Route::get('/latest_product', 'API\Front\ProductController@latest_product');


    Route::get('/allCountries', 'API\Front\CountryController@allCountries');
    Route::get('/allCurrencies', 'API\Front\CurrencyController@allCurrencies');

    Route::post('/checkout', 'API\Front\CheckoutController@checkoutOrder');
});
Route::group(['prefix' => 'user', 'middleware' => 'jwt.verify'], function () {

    Route::get('/clear-cache', function () {
        $exitCode = Artisan::call('cache:clear');
        // return what you want
    });

    Route::prefix('address')->group(function () {

        Route::get('/kinds', 'API\User\UserAddressesController@get_kinds');

        Route::get('/get', 'API\User\UserAddressesController@get_my_address');

        Route::post('/add', 'API\User\UserAddressesController@add_address');

        Route::post('/edit', 'API\User\UserAddressesController@edit_address');

        Route::post('/remove', 'API\User\UserAddressesController@remove_address');
    });

    Route::prefix('cart')->group(function () {
        Route::post('/store', 'API\Front\CartController@store');
        Route::post('/update/{id}', 'API\Front\CartController@update');
        Route::post('/delete/{id}', 'API\Front\CartController@delete');

        Route::get('/summaryCart', 'API\Front\CartController@summaryCart');
        Route::get('/getMyCart', 'API\Front\CartController@getMyCart');
        Route::get('/paymentMethod', 'API\Front\CartController@paymentMethod');
        Route::post('/checkoutOrder', 'API\Front\CheckoutController@checkoutOrder');
        Route::get('/getMyOrders', 'API\Front\CheckoutController@getMyOrders');
        Route::get('/getOrderById/{id}', 'API\Front\CheckoutController@getOrderById');

        Route::get('/OrderStatus', 'API\Front\OrderController@OrderStatus');

    });

    Route::prefix('favourit')->group(function () {
        Route::post('/store', 'API\User\FavouritesController@store');
        Route::get('/favourits', 'API\User\FavouritesController@index');
        Route::post('/delete/{id}', 'API\User\FavouritesController@delete');
    });
});
// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });
