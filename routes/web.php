<?php

// Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Security\RolePermission;
use App\Http\Controllers\Security\RoleController;
use App\Http\Controllers\Security\PermissionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\LanguageController;

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Artisan;
// Packages
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\GymController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\ClassCategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventCategoryController;
use App\Http\Controllers\CategoryDietController;
use App\Http\Controllers\WorkoutTypeController;
use App\Http\Controllers\DietController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagsController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\BodyPartController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PushNotificationController;
use App\Http\Controllers\PackageCategoryController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\QuotesController;
use App\Http\Controllers\BulkUploadController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ClassBookingController;
use App\Http\Controllers\EventBookingController;
use App\Http\Controllers\MobileAppSettingsWebController;
use App\Http\Controllers\BayometricController; 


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

require __DIR__.'/auth.php';

Route::get('/storage', function () {
    Artisan::call('storage:link');
});

Route::get('optimize', function () {
    Artisan::call('optimize:clear');
});


Route::get('language/{locale}', [ HomeController::class, 'changeLanguage'])->name('change.language');

Route::group(['middleware' => [ 'auth', 'useractive' ]], function () {
    // Permission Module
    Route::resource('permission', PermissionController::class);
    Route::get('permission/add/{type}',[ PermissionController::class, 'addPermission' ])->name('permission.add');
    Route::post('permission/save',[ PermissionController::class, 'savePermission' ])->name('permission.save');

	Route::resource('role', RoleController::class);

    // Dashboard Routes
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
	Route::get('changeStatus', [ HomeController::class, 'changeStatus'])->name('changeStatus');
    Route::get('bayometric', [ BayometricController::class, 'bayometric'])->name('bayometric');

    // Users Module
    Route::resource('users', UserController::class);
    Route::resource('equipment', EquipmentController::class);

    Route::resource('gym', GymController::class);
    Route::resource('class', ClassController::class);
    Route::resource('branches', BranchController::class);
    Route::get('admin/daily-sales-report', [AdminController::class, 'dailySalesReport'])->name('admin.daily-sales-report');
    Route::resource('admin', AdminController::class);
    Route::resource('trainers', TrainerController::class);
    Route::resource('designation', DesignationController::class);
    Route::resource('classcategory', ClassCategoryController::class);

    Route::resource('staffs', StaffController::class);
    Route::resource('events', EventController::class);

    Route::resource('eventcategory', EventCategoryController::class);


    //class
    Route::post('classes/deleteSeleted', [ClassController::class, 'deleteSeleted'])->name('classes.deleteSeleted');
    
    //event
    Route::post('events/deleteSelected', [EventController::class, 'deleteSelected'])->name('events.deleteSelected');


    //assign deit
    Route::get('assigndiet/{user_id}',[ UserController::class, 'assignDietForm' ])->name('add.assigndiet');
    Route::post('assigndiet',[ UserController::class, 'assignDietSave' ])->name('save.assigndiet');
    Route::post('assigndiet-delete',[ UserController::class, 'assignDietDestroy' ])->name('delete.assigndiet');

    Route::get('assigndiet-list',[ UserController::class, 'getAssignDietList'])->name('get.assigndietlist');
    //assign workout
    Route::get('assignworkout/{user_id}',[ UserController::class, 'assignWorkoutForm' ])->name('add.assignworkout');
    Route::post('assignworkout',[ UserController::class, 'assignWorkoutSave' ])->name('save.assignworkout');
    Route::post('assignworkout-delete',[ UserController::class, 'assignWorkoutDestroy' ])->name('delete.assignworkout');

    Route::get('assignworkout-list',[ UserController::class, 'getAssignWorkoutList'])->name('get.assignworkoutlist');
    
    Route::resource('subscriptions', App\Http\Controllers\SubscriptionController::class);

    //Fitness CategoryDiet 
    Route::resource('categorydiet', CategoryDietController::class);
    
    //Fitness Workout 
    Route::resource('workouttype', WorkoutTypeController::class);

    Route::resource('diet', DietController::class);
    Route::resource('category', CategoryController::class);
    
    //FitnessTags
    Route::resource('tags', TagsController::class);
    //Fitnessleval
    Route::resource('level', LevelController::class);

    Route::resource('bodypart', BodyPartController::class);

    Route::resource('exercise', ExerciseController::class);

    Route::resource('workout', WorkoutController::class);

    Route::post('workoutdays-exercise-delete', [ WorkoutController::class , 'workoutDaysExerciseDelete'])->name('workoutdays.exercise.delete');

    Route::resource('post', PostController::class);
    Route::post('/store-tag', [PostController::class, 'storeTag'])->name('store.tag');
    Route::get('assignpost-list',[ UserController::class, 'getAssignPostList'])->name('get.assignpostlist');

    Route::resource('comment', CommentController::class);

    Route::resource('report', ReportController::class);
    

    
    //product
    Route::resource('product',ProductController::class);
    Route::resource('productcategory',ProductCategoryController::class);

    Route::resource('package',PackageController::class);

    Route::post('remove-file',[ HomeController::class, 'removeFile' ])->name('remove.file');
    
    Route::get('setting/{page?}', [ SettingController::class, 'settings'])->name('setting.index');
    Route::post('layout-page', [ SettingController::class, 'layoutPage'])->name('layout_page');
    Route::post('settings/save', [ SettingController::class , 'settingsUpdates'])->name('settingsUpdates');
    Route::post('mobile-config-save',[ SettingController::class , 'settingUpdate'])->name('settingUpdate');
	Route::post('env-setting', [ SettingController::class , 'envChanges'])->name('envSetting');
    Route::post('payment-settings/save',[ SettingController::class , 'paymentSettingsUpdate'])->name('paymentSettingsUpdate');

    Route::post('get-lang-file', [ LanguageController::class, 'getFile' ] )->name('getLanguageFile');
    Route::post('save-lang-file', [ LanguageController::class, 'saveFileContent' ] )->name('saveLangContent');

    Route::post('update-profile', [ SettingController::class , 'updateProfile'])->name('updateProfile');
    Route::post('change-password', [ SettingController::class , 'changePassword'])->name('changePassword');

    Route::get('pages/term-condition',[ SettingController::class, 'termAndCondition'])->name('pages.term_condition');
    Route::post('term-condition-save',[ SettingController::class, 'saveTermAndCondition'])->name('pages.term_condition_save');

    Route::get('pages/privacy-policy',[ SettingController::class, 'privacyPolicy'])->name('pages.privacy_policy');
    Route::post('privacy-policy-save',[ SettingController::class, 'savePrivacyPolicy'])->name('pages.privacy_policy_save');

    Route::resource('pushnotification', PushNotificationController::class);

    Route::resource('packagecategory', PackageCategoryController::class);
    Route::resource('subscription', SubscriptionController::class);
    Route::get('remaining-amount/{id}/{user_id}', [SubscriptionController::class,'remaining_amount'])->name('users.remaining_amount');
    Route::post('pay-remaining-amount', [SubscriptionController::class,'pay_remaining_amount'])->name('pay_remaining_amount');

    Route::get('transaction-history/{id}/{user_id}', [SubscriptionController::class,'transaction_history'])->name('transaction-history');
    Route::get('renew-now/{id}/{user_id}', [SubscriptionController::class,'renew_now'])->name('renew-now');
    Route::post('renew-now-api', [SubscriptionController::class,'renew_now_api'])->name('renew-now-api');
    Route::get('app_settings/{page?}', [MobileAppSettingsWebController::class, 'index'])->name('mobile_app_settings');
    Route::post('app_settings_layout', [MobileAppSettingsWebController::class, 'layouts'])->name('app-settings-layout');
    Route::post('app_settings/home_screen_banner/update', [MobileAppSettingsWebController::class, 'updateHomeScreenBanners'])->name('mobile_app_home_screen_banner_update');



    Route::resource('quotes', QuotesController::class);

    Route::resource('class-booking', ClassBookingController::class);

    Route::get('get-class-according-category-and-date', [ClassBookingController::class,'get_class_according_category_and_date']);
    Route::get('get-class-detail', [ClassBookingController::class,'get_class_detail']);
    Route::get('view-class-booking-invoice/{id}',[ InvoiceController::class, 'view_class_booking_invoice' ])->name('view-class-booking-invoice');

    Route::resource('event-booking', EventBookingController::class);

    Route::get('get-event-according-category-and-date', [EventBookingController::class,'get_event_according_category_and_date']);
    Route::get('get-event-detail', [EventBookingController::class,'get_event_detail']);
    Route::get('view-event-booking-invoice/{id}',[ InvoiceController::class, 'view_event_booking_invoice' ])->name('view-event-booking-invoice');

    Route::post('search-user',[ HomeController::class, 'searchuser' ])->name('search-user');

});

Route::get('/ajax-list',[ HomeController::class, 'getAjaxList' ])->name('ajax-list');


//Auth pages Routs
Route::group(['prefix' => 'auth'], function() {
    Route::get('signin', [HomeController::class, 'signin'])->name('auth.signin');
    Route::get('signup', [HomeController::class, 'signup'])->name('auth.signup');
    Route::get('confirmmail', [HomeController::class, 'confirmmail'])->name('auth.confirmmail');
    Route::get('lockscreen', [HomeController::class, 'lockscreen'])->name('auth.lockscreen');
    Route::get('recover-password', [HomeController::class, 'recoverpw'])->name('auth.recover-password');
    Route::get('userprivacysetting', [HomeController::class, 'userprivacysetting'])->name('auth.userprivacysetting');
});

//Error Page Route
Route::group(['prefix' => 'errors'], function() {
    Route::get('error404', [HomeController::class, 'error404'])->name('errors.error404');
    Route::get('error500', [HomeController::class, 'error500'])->name('errors.error500');
    Route::get('maintenance', [HomeController::class, 'maintenance'])->name('errors.maintenance');
});



//Extra Page Routs
Route::get('privacy-policy',[ HomeController::class, 'privacyPolicy' ])->name('privacyPolicy');
Route::get('terms-condition',[ HomeController::class, 'termsCondition' ])->name('termsCondition');


Route::get('get-trainer-according-gym',[ TrainerController::class, 'get_trainer_according_gym' ])->name('get-trainer-according-gym');
Route::get('get-package-according-gym',[ PackageController::class, 'get_package_according_gym' ])->name('get-package-according-gym');
Route::get('get-manager-according-gym',[ BranchController::class, 'get_manager_according_gym' ])->name('get-manager-according-gym');

 


Route::get('/clear-cache', function() {
    Artisan::call('optimize:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('config:cache');
    echo "success";
});

Route::get('bulk-upload',[ BulkUploadController::class, 'bulk_upload' ])->name('bulk-upload');
Route::post('bulk-upload-api',[ BulkUploadController::class, 'bulk_upload_api' ])->name('bulk-upload-api');

Route::get('view-invoice/{id}/{user_id}',[ InvoiceController::class, 'view_invoice' ])->name('view-invoice');
Route::get('view-single-invoice/{id}/{user_id}/{transaction_id}',[ InvoiceController::class, 'view_single_invoice' ])->name('view-single-invoice');


