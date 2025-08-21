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
$lang = LaravelLocalization::getCurrentLocale();

// Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']], function () {

// Route::group([
//     'prefix' => $lang,
//     'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
// ], function () {    

// Route::middleware(['telescope'])->group(function () {
    Route::any('/ngeniusHook','API\Front\OrderController@ngeniusHook');
    
    
    
        // Common Contnet SECTION
        Route::any('/home', 'API\Front\CommonContentController@index');
        Route::get('/add-watermark-to-all-images', 'API\Front\CommonContentController@addWatermarkToAllImagesInFolder');

    
        Route::get('/currencies', 'API\Front\CommonContentController@currencies');
    
        // LANGUAGES SECTION
        Route::get('/languages', 'API\Front\LanguageController@get_languages');
    
        // CATEGORY SECTION
        // Route::post('category_detail', 'API\Front\CommonContentController@category_details');
    
        // ORDER SECTION
    
    
        // PRODCT SECTION
        Route::prefix('product')->group(function () {
    
            Route::any('/detail', 'API\Front\ProductController@product_details');
    
            // Route::post('/search', 'API\Front\ProductController@search_product');
            
             Route::any('/search-productok', 'API\Front\ProductController@search_product');
             Route::any('/search-all-product', 'API\Front\ProductController@search_all_product');
             Route::any('/search-product-by-name', 'API\Front\ProductController@search_product_by_name');
             
             Route::any('/product_by_categories', 'API\Front\CommonContentController@product_by_categories');
             
    
            // Route::post('/filter', 'API\Front\ProductController@productWithFilter');
    
            Route::any('/get_by_vendor', 'API\Front\ProductController@products_by_vendor_id');
    
            // Route::post('/flash_deals', 'API\Front\ProductController@get_flash_deals');
    
            Route::any('/get_wishlist', 'API\Front\ProductController@getWishlist');
    
            Route::any('/add_wishlist', 'API\Front\ProductController@addWishlist');
    
            Route::any('/remove_wishlist', 'API\Front\ProductController@removeWishlist');
    
            Route::get('/related/{slug}', 'API\Front\ProductController@related_product');
    
            Route::get('/reviews/{id}', 'API\Front\ProductController@product_reviews');
    
            Route::any('/item/review_by_user', 'API\Front\ProductController@getReviewProductByUser');
    
            Route::any('/item/review', 'API\Front\ProductController@addReviewProduct');
    
            Route::any('/item/edit_review', 'API\Front\ProductController@editReviewProduct');
    
            Route::any('/item/remove_review', 'API\Front\ProductController@removeReviewProduct');
            Route::any('/item/checkAttribute', 'API\Front\ProductController@checkAttribute');
        });
    
        // VENDOR SECTION
        Route::prefix('vendor')->group(function () {
    
            Route::any('/vendors', 'API\Front\CommonContentController@vendors');
            Route::any('/search_vendors', 'API\Front\CommonContentController@searchVendors');
    
            Route::any('/vendor_detail', 'API\Front\CommonContentController@vendor_details');
        });
    
        // USER SECTION
        Route::prefix('user')->group(function () {
    
            // User Login
    
            // User Register
    
            // User Forgot
            Route::any('/forgot', 'API\User\ForgotController@forgot');
            
            Route::any('resetPassword', 'API\User\ForgotController@updatePassword');
    
            // User reset password
            Route::any('/reset_password', 'API\User\ResetPasswordController@update_password');
    
            Route::any('/update_profile', 'API\User\UserController@profileupdate');
            
            Route::any('/update_profile_image', 'API\User\UserController@profileupdateImage');
            
         
            
            Route::get('/deleteUserAndRelatedData', 'API\User\UserController@deleteUserAndRelatedData');
            
    
            // Route::prefix('address')->group(function () {
    
            //     Route::get('/kinds', 'API\User\UserAddressesController@get_kinds');
    
            //     Route::get('/get', 'API\User\UserAddressesController@get_my_address');
    
            //     Route::post('/add', 'API\User\UserAddressesController@add_address');
    
            //     Route::post('/edit', 'API\User\UserAddressesController@edit_address');
    
            //     Route::post('/remove', 'API\User\UserAddressesController@remove_address');
    
            // });
    
        });
    
    
    
    Route::group(['prefix' => 'user', 'middleware' => 'api'], function () {
        Route::any('/login', 'API\User\LoginController@login');
        Route::any('/logout', 'API\User\LoginController@logout');
        Route::any('/validateMobileNumber', 'API\User\LoginController@validateMobileNumber');
        Route::any('/sendVerificationCode', 'API\User\LoginController@sendVerificationCode');
        Route::any('/existMobile', 'API\User\LoginController@existMobile');
        Route::any('/register', 'API\User\RegisterController@register');
        Route::any('/sign_in_complete', 'API\User\RegisterController@signInComplete');
        Route::get('/categories', 'API\Front\CommonContentController@categories');
        Route::any('/lang', 'API\Front\CommonContentController@lang');
        Route::get('/categories_with_subs_products', 'API\Front\CommonContentController@CategoriesWithSubwithProduct');
        Route::get('/subcategories/{id}', 'API\Front\CommonContentController@subcategories');
        Route::get('/childcategories/{id}', 'API\Front\CommonContentController@childcategories');
        Route::get('/getProducts', 'API\Front\ProductController@getProducts');
        Route::get('/latest_product', 'API\Front\ProductController@latest_product');
        Route::get('/trending', 'API\Front\ProductController@trending');
        Route::get('/Best_seller', 'API\Front\ProductController@Best_seller');
        Route::get('/top_product', 'API\Front\ProductController@top_product');
        Route::get('/deposit_product', 'API\Front\ProductController@deposit_product');
        Route::get('categories-with-products', 'API\Front\ProductController@getCategoriesWithProducts');
        Route::any('related-products', 'API\Front\ProductController@getRelatedProducts');
        Route::any('/flash_deals', 'API\Front\ProductController@get_flash_deals');
        Route::any('category_detail', 'API\Front\CommonContentController@category_details');
        Route::prefix('product')->group(function () {
            Route::any('filter', 'API\Front\ProductController@productWithFilter');
            Route::any('evaluate', 'API\Front\ProductController@evaluate');
            Route::any('evaluate/edit', 'API\Front\ProductController@update_evaluate');
            Route::any('evaluate/delete', 'API\Front\ProductController@delete_evaluate');
        });
        
        // Route::get('/clear-cache', function () {
        //     $exitCode = Artisan::call('cache:clear');
        //     // return what you want
        // });
    
        Route::get('/allCountries', 'API\Front\CountryController@allCountries');
        Route::get('/allCurrencies', 'API\Front\CurrencyController@allCurrencies');
    
        Route::any('/checkout', 'API\Front\CheckoutController@checkoutOrder');
        Route::any('/buy_now', 'API\Front\CheckoutController@buyNow');
        Route::any('/get_coupone_information', 'API\Front\CheckoutController@get_coupone_information');
        
    
          
                       Route::match(['get', 'post'], '/detail_product', 'API\Front\ProductController@product_details');

        
            Route::any('/sliders', 'API\Front\CommonContentController@sliders');
    
    
    
    });
    Route::group(['prefix' => 'user', 'middleware' => 'jwt.verify'], function () {
    
        Route::prefix('address')->group(function () {
    
            Route::get('/kinds', 'API\User\UserAddressesController@get_kinds');
    
            Route::get('/get', 'API\User\UserAddressesController@get_my_address');
    
            Route::any('/add', 'API\User\UserAddressesController@add_address');
    
            Route::any('/edit', 'API\User\UserAddressesController@edit_address');
    
            Route::any('/remove', 'API\User\UserAddressesController@remove_address');
        });
        Route::prefix('support')->group(function () {
    
            Route::any('/add', 'API\Front\SupportController@add');
            Route::get('/product', 'API\Front\SupportController@getProduct');
             Route::any('/product/search', 'API\Front\SupportController@searchProduct');
            Route::get('/get', 'API\Front\SupportController@getSupport');
            Route::get('/get/{id}', 'API\Front\SupportController@getSupport');
            Route::any('/pay', 'API\Front\SupportController@paySupport');
            Route::any('/reply', 'API\Front\SupportController@replySupport');
    
           
        });
        Route::prefix('cart')->group(function () {
            Route::any('/store', 'API\Front\CartController@store');
            Route::any('/store3', 'API\Front\CartController@store22');
            Route::any('/coupone_remove', 'API\Front\CheckoutController@removeCouponFromOrder');
           
            Route::any('/store2', 'API\Front\CartController@store2');
            Route::any('/plus_minus', 'API\Front\CartController@plus_minus');
            
            Route::any('/update', 'API\Front\CartController@update');
            Route::any('/delete/{id}', 'API\Front\CartController@delete');
            Route::any('/delete', 'API\Front\CartController@delete_cart');
            Route::any('/summaryBeforeOrder', 'API\Front\CheckoutController@summaryBeforeOrder');
    
            Route::get('/summaryCart', 'API\Front\CartController@summaryCart');
            Route::get('/getMyCart', 'API\Front\CartController@getMyCart');
            Route::get('/paymentMethod', 'API\Front\CartController@paymentMethod');
            Route::any('/checkoutOrder', 'API\Front\CheckoutController@checkoutOrder');
            Route::any('/updateOrder/{id}', 'API\Front\CheckoutController@updateOrder');
            Route::get('/getMyOrders', 'API\Front\CheckoutController@getMyOrders');
            Route::get('/getMyOrders1', 'API\Front\CheckoutController@getMyOrders1');
            Route::get('/getOrderById/{id}', 'API\Front\CheckoutController@getOrderById');
    
            Route::get('/OrderStatus', 'API\Front\OrderController@OrderStatus');
            Route::get('/PaymentStatus', 'API\Front\OrderController@PaymentStatus');
        });
    
        Route::prefix('favourit')->group(function () {
            Route::any('/store', 'API\User\FavouritesController@store');
            Route::get('/favourits', 'API\User\FavouritesController@index');
            Route::any('/delete/{id}', 'API\User\FavouritesController@delete');
        });
    
        Route::prefix('order')->group(function () {
    
            Route::any('/get_by_user', 'API\Front\OrderController@get_orders_by_user_id');
    
            Route::any('/track', 'API\Front\OrderController@track_order');
    
            Route::any('/cancel', 'API\Front\OrderController@cancel_order_by_id');
            Route::any('/complate', 'API\Front\OrderController@complated_order');
            Route::any('/delivery', 'API\Front\OrderController@delivery_order');
            Route::any('/process', 'API\Front\OrderController@processing_order');
            Route::any('/pending', 'API\Front\OrderController@pending_order');
            
            Route::any('/ngeniusHook','API\Front\OrderController@ngeniusHook');
        });
        
      Route::prefix('notifications')->group(function () {

   
        Route::get('/get', 'API\Front\NotificationController@index');
        Route::get('/unread', 'API\Front\NotificationController@Unread');
        Route::get('/read/{id}', 'API\Front\NotificationController@read');
        Route::get('/read_all', 'API\Front\NotificationController@read_all');
        Route::get('/remove/{id}', 'API\Front\NotificationController@remove');
        Route::get('/remove_all', 'API\Front\NotificationController@remove_all');
           
    // });
});

    
    });
// });    
    
// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });
// });
