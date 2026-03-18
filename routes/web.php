<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CarCategoryController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CmsFrontendController;
use App\Http\Controllers\CmsGroupsController;
use App\Http\Controllers\CmsInfoController;
use App\Http\Controllers\CmsMenuController;
use App\Http\Controllers\CmsUploadsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\FeaturesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SeasonController;
use APp\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

// Language Switch
Route::get('lang/{locale}', function ($locale) {
    session(['locale' => in_array($locale, ['en', 'el', 'it']) ? $locale : 'en']);
    return back();
});

Route::get('verify-email/{token}', [AccountController::class, 'verifyEmail'])->name('verify.email');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/info/kefalonia', [CmsFrontendController::class, 'kefalonia'])->name('kefalonia');
Route::get('/info/terms',[CmsFrontendController::class,'termsandcondition'])->name('termandconditions');
Route::get('info/offers',[CmsFrontendController::class,'specialoffers'])->name('specialoffers');
Route::get('/company', [CmsFrontendController::class, 'ourcompany'])->name('company');
Route::get('/info/{key}', [CmsFrontendController::class, 'showCmsPage'])->name('showcmscontent');

Route::get('/cms/{info_key}', [HomeController::class, 'dynamicpage'])->name('cms.show');

Route::get('/our_cars', [HomeController::class, 'all_cars'])->name('our_cars');
Route::get('/our_cars', [HomeController::class, 'filterCars'])->name('filter_cars');

Route::get('/contact', [ContactController::class, 'index'])->name('contact_form');
Route::post('/contact', [ContactController::class, 'store'])->name('contact_form.store');

Route::get('/index/contact',[ContactController::class,'contact_listing'])->name('contact_index');
Route::get('/view/contact/{id}',[ContactController::class,'contact_details'])->name('contact_details');
Route::get('/contact/{id}',[ContactController::class,'destroy'])->name('delete_contact');
Route::delete('/contact/bulk-delete', [ContactController::class,'deleteMultiple'])->name('bulk_delete_contact');

Route::get('/login',[AccountController::class,'login'])->name('login');
Route::post('/login',[AccountController::class,'loginuser']);
Route::post('/logout', [AccountController::class, 'logout'])->name('logout');

// Car Managments System
Route::middleware('auth')->group(function () {
    Route::get('/index/car',[CarController::class,'car_listing'])->name('car_listing');
    Route::get('/cars/create', [CarController::class, 'create'])->name('create_car');
    Route::post('/cars/store',[CarController::class,'store'])->name('store_car');
    Route::get('/car/edit/{id}',[CarController::class,'edit'])->name('edit_car');
    Route::patch('/car/{id}',[CarController::class,'update'])->name('update_car');
    Route::get('/car/{id}',[CarController::class,'destroy'])->name('delete_car');
    Route::delete('/cars/bulk-delete', [CarController::class,'bulkDelete'])->name('bulk_delete_cars');
    Route::get('/seasons/index',[CarController::class,'pricing_list'])->name('pricing_list');
    Route::post('/cars/sort', [CarController::class, 'ordersort'])->name('cars.reorder');

    Route::get('/index/category',[CarCategoryController::class,'index'])->name('car_category');
    Route::get('/category/create',[CarCategoryController::class,'create'])->name('create_category');
    Route::post('/category/store',[CarCategoryController::class,'store'])->name('store_category');
    Route::get('/category/edit/{id}',[CarCategoryController::class,'edit'])->name('edit_category');
    Route::patch('/category/{id}',[CarCategoryController::class,'update'])->name('update_category');
    Route::get('/category/{id}',[CarCategoryController::class,'destroy'])->name('delete_category');
    Route::delete('/delete-multiple-categories', [CarCategoryController::class, 'deleteMultiple'])->name('delete_multiple_categories');

    Route::get('/index/features',[FeaturesController::class,'features_listing'])->name('features_listing');
    Route::get('/car-feature/create', [FeaturesController::class, 'create'])->name('car-feature.create');
    Route::post('/car-feature/store', [FeaturesController::class, 'store'])->name('car-feature.store');
    Route::get('/features/edit/{id}',[FeaturesController::class,'edit'])->name('edit_features');
    Route::patch('/features/{id}',[FeaturesController::class,'update'])->name('update_features');
    Route::get('/features/{id}',[FeaturesController::class,'destroy'])->name('delete_features');
    Route::delete('/delete-multiple-features', [FeaturesController::class, 'deleteMultiple'])->name('delete_multiple_feature');
    Route::post('/features/reorder', [FeaturesController::class, 'reorder'])->name('features.reorder');

//Banners
Route::get('/index/banner',[BannerController::class,'index'])->name('banner_listing');
Route::get('/banner/create',[BannerController::class,'create'])->name('banner_create');
Route::post('/banner/store',[BannerController::class,'store'])->name('banner_store');
Route::get('/banner/edit/{id}',[BannerController::class,'edit'])->name('edit_banner');
Route::patch('/banner/update/{id}',[BannerController::class,'update'])->name('update_banner');
Route::get('/banner/{id}',[BannerController::class,'destroy'])->name('delete_banner');
Route::delete('/banners_deleted', [BannerController::class,'deleteMultiple'])->name('bulk_delete_banners');
Route::post('/banner/sort', [BannerController::class, 'bannersort'])->name('banners.reorder');

//Periods(Seasons)
Route::get('/index/season',[SeasonController::class,'index'])->name('season_lisitng');
Route::get('/season/create',[SeasonController::class,'create'])->name('season_create');
Route::post('/season/store',[SeasonController::class,'store'])->name('season_store');
Route::get('/season/edit/{id}',[SeasonController::class,'edit'])->name('edit_season');
Route::patch('/season/update/{id}',[SeasonController::class,'update'])->name('update_season');
Route::delete('/season/{id}',[SeasonController::class,'destroy'])->name('season_delete');

// Cms Infos
Route::get('/index/cms_info',[CmsInfoController::class,'index'])->name('cmsinfo_lisitng');
Route::get('/cms_info/create',[CmsInfoController::class,'create'])->name('cmsinfo_create');
Route::post('/cms_info/store',[CmsInfoController::class,'store'])->name('cmsinfo_store');
Route::get('/cms_info/edit/{id}',[CmsInfoController::class,'edit'])->name('cmsinfo_edit');
Route::patch('/cms_info/update/{id}',[CmsInfoController::class,'update'])->name('cmsinfo_update');
Route::get('/cms_info/{id}',[CmsInfoController::class,'destroy'])->name('cmsinfo_delete');
Route::delete('/delete-multiple-smsinfo', [CmsInfoController::class, 'deleteMultiple'])->name('CmsInfo.deleteMultiple');
Route::post('/cms_info/sort', [CmsInfoController::class, 'cmsinfosort'])->name('cmsinfo.reorder');

// Locations
Route::get('/location/index',[LocationController::class,'index'])->name('location.index');
Route::get('/location/create',[LocationController::class,'create'])->name('location.create');
Route::post('/locations/store', [LocationController::class, 'store'])->name('locations.store');
Route::get('/location/edit/{id}',[LocationController::class,'edit'])->name('location.edit');
Route::post('/location/update/{id}',[LocationController::class,'update'])->name('location.update');
Route::get('/location/delete/{id}',[LocationController::class,'destroy'])->name('location.delete');
Route::delete('/delete-multiple-location', [LocationController::class, 'deleteMultiple'])->name('delete_multiple_location');  
Route::post('/location/sort', [LocationController::class, 'locationsort'])->name('locations.reorder');

// Cms Uploads
Route::get('/index/cms_upload',[CmsUploadsController::class,'index'])->name('cmsuploads_listing');
Route::get('/cms_upload/edit/{id}',[CmsUploadsController::class,'edit'])->name('cmsupload_edit');
Route::patch('/cms_upload/update/{id}',[CmsUploadsController::class,'update'])->name('cmsupload_update');
Route::get('/cms_upload/delete/{id}',[CmsUploadsController::class,'destroy'])->name('cmsupload_delete');
Route::delete('/delete-multiple-uploads',[CmsUploadsController::class,'deleteMultiple'])->name('cmsuploads_multiple_delete');

// Discount controller
Route::get('/index/discount',[DiscountController::class,'index'])->name('discount_index');
Route::get('/discount/create',[DiscountController::class,'create'])->name('discount_create');
Route::post('/discount/store', [DiscountController::class, 'store'])->name('discount_store');
Route::get('/discount/edit/{id}',[DiscountController::class,'edit'])->name('discount_edit');
Route::post('/discount/update/{id}',[DiscountController::class,'update'])->name('discount_update');
Route::get('/discount/delete/{id}',[DiscountController::class,'destroy'])->name('discount_delete');
Route::delete('/delete-multiple-discount', [DiscountController::class, 'deleteMultiple'])->name('discount_deleteMultiple');

// Cms Menu Routes
Route::get('/cms-menu/list', [CmsMenuController::class, 'index'])->name('cmsMenu.index');
Route::get('/cms-menu/create', [CmsMenuController::class, 'create'])->name('cmsMenu.create');
Route::post('/cms-menu/store', [CmsMenuController::class, 'store'])->name('cmsMenu.store');
Route::get('/cms-menu/edit/{id}', [CmsMenuController::class, 'edit'])->name('cmsMenu.edit');
Route::post('/cms-menu/update/{id}', [CmsMenuController::class, 'update'])->name('cmsMenu.update');
Route::get('/cms-menu/delete/{id}', [CmsMenuController::class, 'destroy'])->name('cmsMenu.delete');
Route::delete('/cms-menu/deleteMultiple', [CmsMenuController::class,'deleteMultiple'])->name('CmsMenu.deleteMultiple');

// Cms Setting
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/cms/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/cms/settings', [SettingController::class, 'store'])->name('admin.settings.store');
    Route::get('/cms/settings/general_en', [SettingController::class, 'general_en'])->name('admin.settings.general_en');
    Route::get('/cms/settings/map', [SettingController::class, 'map'])->name('admin.settings.map');
    Route::get('/cms/settings/functions', [SettingController::class,'functions'])->name('admin.settings.functions');
    Route::get('/cms/settings/application', [SettingController::class,'application'])->name('admin.settings.application');
    Route::get('/cms/settings/cardlink', [SettingController::class,'cardlink'])->name('admin.settings.cardlink');
    Route::delete('/settings/logo/delete', [SettingController::class, 'deleteLogo'])->name('settings.logo.delete');
});

// Cms Groups
Route::get('/index/CmsGroups', [CmsGroupsController::class, 'index'])->name('roles.index');
Route::get('/cmsgroups/create', [CmsGroupsController::class, 'create'])->name('roles.create');
Route::post('/cmsgoups/store', [CmsGroupsController::class, 'store'])->name('roles.store');
Route::get('/cmsgroups/{role}/edit', [CmsGroupsController::class, 'edit'])->name('roles.edit');
Route::put('/cmsgroups/{role}', [CmsGroupsController::class, 'update'])->name('roles.update');
Route::get('/cmsgroups/{role}', [CmsGroupsController::class, 'destroy'])->name('roles.destroy');
Route::delete('/delete-multiple-groups', [CmsGroupsController::class, 'deleteMultiple'])->name('delete_multiple_cmsgroups');

// Cms User
Route::get('/index/cmsuser',[AccountController::class,'index'])->name('cmsuser_index');
Route::get('/cmsuser/create',[AccountController::class,'create'])->name('cmsuser_create');
Route::post('/cmsuser/store', [AccountController::class, 'store'])->name('cmsuser_store');
Route::get('/cmsuser/edit/{id}',[AccountController::class,'edit'])->name('edit_cmsuser');
Route::patch('/cmsuser/update/{id}',[AccountController::class,'update'])->name('update_cmsuser');
Route::get('/cmsuser/delete/{id}',[AccountController::class,'destroy'])->name('delete_cmsuser');
Route::delete('/cmsuser_deleted', [AccountController::class,'deleteMultiple'])->name('bulk_delete_cmsuser');

// System Logs
Route::get('/admin/logs', [LogController::class, 'showLogs'])->name('admin.setting.logs');
Route::post('/admin/logs/delete-line', [LogController::class, 'deleteLogLine'])->name('admin.setting.logs.deleteLine');

});

//////////////////////////////////////////////////////////////////////////////////////////////

// Booking Form


Route::get('/booking', [ReservationController::class, 'showBookingForm'])->name('booking.form');
Route::post('/booking/update-dates', [ReservationController::class, 'updateDates'])->name('booking.updateDates');
Route::post('/booking/validate-discount', [ReservationController::class, 'validateDiscountCode'])->name('booking.validate.discount');

Route::post('/booking/step1/store', [ReservationController::class, 'storeStep1'])->name('booking.step1.store');
Route::post('/booking/step2/store', [ReservationController::class, 'storeStep2'])->name('booking.step2.store');
Route::post('/store-tooltip', [ReservationController::class, 'savetooltip']);
Route::post('/booking/store-step3', [ReservationController::class, 'storeStep3'])->name('booking.storeStep3');
Route::get('/booking/session-data', [ReservationController::class, 'getSessionData'])->name('booking.session.data');
Route::post('/booking/store-cost-analysis', [ReservationController::class, 'storeCostAnalysis']);
Route::post('/finalize-booking', [ReservationController::class, 'finalizeBooking'])->name('booking.store');

Route::get('/thankyou', [ReservationController::class, 'thankYou'])->name('booking.thankyou');
Route::get('/search-booking', [ReservationController::class, 'searchBookingForm'])->name('searchBookingForm');
Route::get('/search-booking-result', [ReservationController::class, 'searchBooking'])->name('searchBooking');

Route::post('/send-booking-confirmation', [ReservationController::class, 'sendBookingConfirmation']);

Route::get('/bookings/pending', [ReservationController::class, 'awaitingapproval'])->name('awaiting_approval.index');
Route::get('/booking/{id}/approve', [ReservationController::class, 'approve'])->name('booking.approve');
Route::get('/booking/view/{token}', [ReservationController::class, 'showByToken'])->name('booking.frontend');

Route::post('/create-payment-intent', [ReservationController::class, 'createPaymentIntent']);
Route::post('/confirm-payment', [ReservationController::class, 'confirmPayment']);


////////////////////////////////////////////////////////////////////////////////////////////////

// Reservation Admin Backend
Route::get('/index/booking',[ReservationController::class,'bookingindex'])->name('bookingindex');
Route::get('/bookings/{id}/edit', [ReservationController::class, 'bookingedit'])->name('bookings.edit');
Route::post('/bookings/{id}', [ReservationController::class, 'update'])->name('bookings.update');
Route::get('/bookings/{id}', [ReservationController::class, 'destroy'])->name('reservation.destroy');
Route::delete('/delete-multiple-booking', [ReservationController::class, 'deleteMultiple'])->name('delete_multiple_booking');
Route::get('/calendar/Booking', [ReservationController::class, 'showCalendar'])->name('calendar');

Route::post('/booking-approved-notification', [ReservationController::class, 'sendApprovalNotification']);

// Payment
Route::get('/index/payment',[PaymentController::class,'paymentindex'])->name('paymentindex');
Route::get('/payment/view/{id}',[PaymentController::class,'paymentedit'])->name('edit_payment');
Route::get('/payment/{id}',[PaymentController::class,'destroy'])->name('delete_payment');
Route::delete('/delete-multiple-payment', [PaymentController::class, 'deleteMultiple'])->name('delete_multiple_payment');



////////////////////////////////////////////////////////////////////////////////////////////////

Route::get('/cms/main/phpinfo', function () {
    phpinfo();
    exit; 
});

// Clear Cache
Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    return redirect()->back()->with('message', 'Cache Cleared Successfully!');
})->name('clear.cache');

Route::get('/cms/uploads/cache_flush', function () {
    $cachePath = storage_path('app/public/cache/images');

    if (File::exists($cachePath)) {
        File::cleanDirectory($cachePath); 
    }

    return redirect()->back()->with('message', 'Image Cache Cleared Successfully!');
})->name('clear.image.cache');



////////////////////////////////////////////////////////////////////////////////////////////////
// Route::view('/company', 'company')->name('company');
// Route::view('/info/kefalonia', 'kefalonia')->name('kefalonia');
// Route::view('/info/faq','faq')->name('faq');
// Route::view('/info/privacypolicy','privacypolicy')->name('privacypolicy');
// Route::view('/info/transactionsecur','transactionsecur')->name('transactionsecur');


// Route::get('/test-email', function () {
//     \Mail::raw('Test email from Laravel using cPanel SMTP', function ($message) {
//         $message->to('test@gmail.com')
//                 ->subject('Test Email');
//     });

//     return 'Email sent!';
// });

