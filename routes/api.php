<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API;
use App\Models\Share;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('register',[ API\UserController::class, 'register']);
Route::post('login',[ API\UserController::class, 'login']);
Route::post('forget-password',[ API\UserController::class, 'forgetPassword']);
Route::post('social-mail-login',[ API\UserController::class, 'socialMailLogin' ]);
Route::post('social-otp-login',[ API\UserController::class, 'socialOTPLogin' ]);
Route::get('user-detail',[ API\UserController::class, 'userDetail']);
Route::get('get-appsetting', [ API\UserController::class, 'getAppSetting'] );

Route::get('save-attendance',[ API\AttendanceController::class, 'save_attendance']);
Route::get('get-attendance',[ API\AttendanceController::class, 'get_attendance']);


Route::group(['middleware' => ['auth:sanctum']], function () {

    Route::get('dashboard-detail',[ API\DashboardController::class, 'dashboard']);
    Route::post('update-profile', [ API\UserController::class, 'updateProfile']);
    Route::post('change-password', [ API\UserController::class, 'changePassword']);
    Route::post('update-user-status', [ API\UserController::class, 'updateUserStatus']);
    Route::post('delete-user-account', [ API\UserController::class, 'deleteUserAccount']);
    Route::get('logout',[ API\UserController::class, 'logout']);

    Route::get('payment-gateway-list', [ API\PaymentGatewayController::class, 'getList'] );

    Route::get('assign-diet-list', [ API\AssignUserController::class, 'getAssignDiet' ]);
    Route::get('assign-workout-list', [ API\AssignUserController::class, 'getAssignWorkout' ]);

    Route::get('equipment-list', [ API\EquipmentController::class, 'getList' ]);

    Route::get('categorydiet-list', [ API\CategoryDietController::class, 'getList' ]);

    Route::get('workouttype-list', [ API\WorkoutTypeController::class, 'getList' ]);

    Route::get('diet-list', [ API\DietController::class, 'getList' ]);
    Route::post('diet-detail', [ API\DietController::class, 'getDetail' ]);

    Route::get('category-list', [ API\CategoryController::class, 'getList' ]);
    Route::get('tags-list', [ API\TagsController::class, 'getList' ]);

    Route::get('level-list', [ API\LevelController::class, 'getList' ]);
    
    Route::get('bodypart-list', [ API\BodyPartController::class, 'getList' ]);
    
    Route::get('workout-list', [ API\WorkoutController::class, 'getList' ]);
    Route::get('workout-detail', [ API\WorkoutController::class, 'getDetail' ]);
    Route::get('workoutday-list', [ API\WorkoutController::class, 'workoutDayList' ]);
    Route::get('workoutday-exercise-list', [ API\WorkoutController::class, 'workoutDayExerciseList' ]);
    
    Route::get('get-favourite-diet', [ API\DietController::class, 'getUserFavouriteDiet' ]);
    Route::post('set-favourite-diet', [ API\DietController::class, 'userFavouriteDiet' ]);

    Route::get('exercise-list', [ API\ExerciseController::class, 'getList' ]);
    Route::get('exercise-detail', [ API\ExerciseController::class, 'getDetail' ]);
   
    Route::get('post-list', [ API\PostController::class, 'getList' ]);
    Route::post('post-detail', [ API\PostController::class, 'getDetail' ]);

    Route::get('get-favourite-workout', [ API\WorkoutController::class, 'getUserFavouriteWorkout' ]);
    Route::post('set-favourite-workout', [ API\WorkoutController::class, 'userFavouriteWorkout' ]);
    
    Route::get('product-list', [ API\ProductController::class, 'getlist']);
    Route::get('productcategory-list', [ API\ProductCategoryController::class, 'getlist']);
    Route::post('product-detail', [ API\ProductController::class, 'getDetail']);

    Route::get('package-list', [ API\PackageController::class, 'getList' ]);

    Route::get('subscriptionplan-list',[ API\SubscriptionController::class, 'getList']);
    Route::post('subscribe-package',[ API\SubscriptionController::class, 'subscriptionSave']);
    Route::post('cancel-subscription',[ API\SubscriptionController::class, 'cancelSubscription']);


    Route::get('get-setting',[ API\DashboardController::class, 'getSetting']);

    Route::post('usergraph-save', [ API\UserGraphController::class, 'saveGraphData']);
    Route::get('usergraph-list', [ API\UserGraphController::class, 'getGraphDataList']);
    Route::post('usergraph-delete', [ API\UserGraphController::class, 'deleteGraphData']);

    Route::post('notification-list', [ API\NotificationController::class, 'getList'] );
    Route::get('notification-detail', [ API\NotificationController::class, 'getNotificationDetail'] );

    Route::get('class-category-list', [ API\ClassController::class, 'class_category_list'] );
    Route::get('class-list', [ API\ClassController::class, 'class_list'] );
    Route::post('assign-user-to-class', [ API\ClassController::class, 'assign_user_to_class'] );
    Route::get('class-detail', [ API\ClassController::class, 'class_detail'] );
    Route::get('class-booking-list', [ API\ClassController::class, 'class_booking_list'] );
    Route::get('class-already-assign', [ API\ClassController::class, 'is_assign_this_user'] );
    Route::get('get-current-month-class-list', [ API\ClassController::class, 'get_current_month_class_list'] );




    Route::get('event-category-list', [ API\EventController::class, 'event_category_list'] );
    Route::get('event-list', [ API\EventController::class, 'event_list'] );
    Route::post('assign-user-to-event', [ API\EventController::class, 'assign_user_to_event'] );
    Route::get('event-detail', [ API\EventController::class, 'event_detail'] );
    Route::get('event-booking-list', [ API\EventController::class, 'event_booking_list'] );
    Route::get('event-already-assign', [ API\EventController::class, 'is_event_assign_this_user'] );
    Route::get('get-current-month-event-list', [ API\EventController::class, 'get_current_month_event_list'] );
    Route::get('get-homepage-banners', [API\MobileAppSettingsAPIController::class, 'listAllMobileBannersHandler']);
    


    Route::get('gym-list', [ API\GymController::class, 'gym_list'] );



    //Post
    Route::get('/client',[API\PostController::class, 'clientlist']);
    Route::get('/categories',[API\PostController::class, 'categorylist'])->name('categorylist');
    Route::get('/taglist',[API\PostController::class, 'taglist'])->name('taglist');
    Route::Post('/createpost',[API\PostController::class, 'createpost'])->name('createpost');
    Route::post('/postlist',[API\PostController::class, 'postlist'])->name('postlist');
    Route::get('/postview/{id}',[API\PostController::class, 'postview'])->name('postview');
    Route::post('/postupdate/{id}',[API\PostController::class, 'postupdate'])->name('postupdate');
    Route::delete('/postdelete/{id}',[API\PostController::class, 'postdelete'])->name('postdelete');
    Route::get('/allPost',[API\PostController::class, 'allPost'])->name('allPost');

    //comment
    Route::get('/commentview/{id}',[API\PostController::class, 'commentlist'])->name('commentlist');
    Route::post('/commentadd',[API\PostController::class, 'commentadd'])->name('commentadd');
    Route::post('/commentedit/{id}',[API\PostController::class, 'commentedit'])->name('commentedit');
    Route::delete('/commentdelete/{id}',[API\PostController::class, 'commentdelete'])->name('commentdelete');

    //report
    Route::post('/reportadd',[API\PostController::class, 'reportadd'])->name('reportadd');
    Route::get('/reportview/{id}',[API\PostController::class, 'reportlist'])->name('reportlist');
    Route::post('/reportedit/{id}',[API\PostController::class, 'reportedit'])->name('reportedit');
    Route::delete('/reportdelete/{id}',[API\PostController::class, 'reportdelete'])->name('reportdelete');

    //view
    Route::post('/clientpostview',[API\PostController::class, 'clientPostView'])->name('clientPostView');

    //like
    Route::post('/clientpostlike',[API\PostController::class, 'clientPostLike'])->name('clientPostLike');
    Route::delete('/likedelete/{id}',[API\PostController::class, 'likeDelete'])->name('likeDelete');

    //share
    Route::post('/clientpostshare',[API\PostController::class, 'clientPostShare'])->name('clientPostShare');

    //bookmark
    Route::get('/bookmarklist/{id}',[API\PostController::class, 'bookmarkList'])->name('bookmarkList');
    Route::post('/postbookmarsadd',[API\PostController::class, 'postBookmarkAdd'])->name('postBookmarsAdd');
    Route::delete('/postbookmarkdelete/{id}',[API\PostController::class, 'postBookmarkDelete'])->name('postBookmarkDelete');

    //followers
    Route::get('/followerslist/{id}',[API\PostController::class, 'followersList'])->name('followersList');
    Route::post('/followersAdd',[API\PostController::class, 'followersAdd'])->name('followersAdd');
    Route::delete('/followersdelete/{id}',[API\PostController::class, 'followersdelete'])->name('followersdelete');
    
    Route::get('/suggestion/{id}', [API\PostController::class, 'suggestion'])->name('suggestion'); 

    //followings
    Route::get('/followingslist/{id}',[API\PostController::class, 'followingsList'])->name('followingsList');
    Route::post('/postfollowingsadd',[API\PostController::class, 'postFollowingsAdd'])->name('postFollowingsAdd');
    Route::delete('/postfollowingsdelete/{id}',[API\PostController::class, 'postFollowingsDelete'])->name('postFollowingsDelete');

    //Search
    Route::post('/usersearch', [API\HomeController::class, 'searchUser'])->name('usersearch');

    //Message
    Route::post('/createmessage', [API\MessageController::class, 'createMessage'])->name('createmessage');
    Route::post('/Updatemessage/{id}',[API\MessageController::class, 'updateMessage'])->name('Updatemessage');
    Route::post('/messagelist',[API\MessageController::class, 'messageList'])->name('messageList');
    Route::delete('/deletemessage/{id}',[API\MessageController::class, 'deleteMessage'])->name('deletemessage');
    Route::post('/messageUserList',[API\MessageController::class, 'messageUserList'])->name('messageUserList');

    //story
    Route::post('/createstory', [API\StoryController::class, 'createStory'])->name('createstory');
    Route::post('/updatestory/{id}',[API\StoryController::class, 'updatestory'])->name('updatestory');
    Route::delete('/deletestory/{id}',[API\StoryController::class, 'deleteStory'])->name('deletestory');
    Route::get('/story24/{id}', [API\StoryController::class, 'story24'])->name('story24');
    Route::get('/allUserPostAndStory/{id}', [API\StoryController::class, 'allUserPostAndStory']);

    //Story_like
    Route::post('/createStoryLike', [API\StoryController::class, 'createStoryLike'])->name('createStoryLike');

    //View_Story
    Route::post('/createviewstory', [API\ViewstoryController::class, 'createviewStory'])->name('createviewstory');
    Route::get('/viewstory/{id}', [API\ViewstoryController::class, 'viewStory'])->name('viewstory');

    //Share
    Route::post('/createsharestory', [API\SharestoryController::class, 'createshareStory'])->name('createsharestory');

    //comment
    Route::post('/createcomment', [API\MessageController::class, 'createComment'])->name('createcomment');

    //story_highlight
    Route::post('/createstoryhighlight', [API\StoryhighlightController::class, 'createStoryhightlight'])->name('createstoryhighlight');
    Route::delete('/deletestoryhighlight/{id}',[API\StoryhighlightController::class, 'deleteStoryhighlight'])->name('deletestoryhighlight');
    Route::get('/viewstoryhighlight/{id}', [API\StoryhighlightController::class, 'viewStoryhighlight'])->name('viewstoryhighlight');

    //user edit
    Route::post('/updateuser/{id}',[API\UserController::class, 'updateUser'])->name('updateuser'); 
    Route::get('/userprofile',[API\UserController::class, 'userprofile'])->name('userprofile'); 

});