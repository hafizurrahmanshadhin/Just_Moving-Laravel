<?php

use App\Http\Controllers\Api\FetchController;
use App\Http\Controllers\Api\FirebaseTokenController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\PropertyOfferController;
use App\Http\Controllers\Api\QueryController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\SpecialityController;
use App\Http\Controllers\Api\ValuationController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SMSController;
use Illuminate\Support\Facades\Route;

//! Auth Routes
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LogoutController::class, 'logout']);
Route::post('/send-otp', [PasswordResetController::class, 'SendOtpToEmail']);
Route::post('/verify-otp', [PasswordResetController::class, 'VerifyOTP']);
Route::post('/reset-password', [PasswordResetController::class, 'ResetPassword']);

//! Specialty Routes
Route::get('/specialities', [SpecialityController::class, 'FetchSpecialities']);
Route::post('/user/specialities', [SpecialityController::class, 'AssignSpecialities']);

//! Profile Routes
Route::get('/profile', [ProfileController::class, 'ShowProfile']);
Route::post('/profile/edit', [ProfileController::class, 'UpdateProfile']);
Route::delete('/profile/delete', [ProfileController::class, 'DeleteAccount']);

//! Property Routes
Route::post('/property/create', [PropertyController::class, 'store'])->middleware('isAgent');
Route::post('/property/update/{id}', [PropertyController::class, 'update'])->middleware('isAgent');
Route::get('/property/list', [PropertyController::class, 'PropertyList'])->middleware(['auth.jwt']);
Route::get('/property/{id}', [PropertyController::class, 'ShowSpecficProperty']);
Route::post('/property/toggle-wild-card', [PropertyController::class, 'MarkAsWildcard']);
Route::post('/property/mark-as-sold', [PropertyController::class, 'MarkAsSold']);
Route::post('/property/mark-as-schedule', [PropertyController::class, 'MarkAsSchedule']);
Route::get('/recommended-properties/{id}', [QueryController::class, 'RecommendedProperties'])->middleware('user');

//! Wishlist Routes
Route::middleware('user')->group(function () {
    Route::post('/wishlist/add', [WishlistController::class, 'AddToWishlist']);
    Route::get('/wishlist/view', [WishlistController::class, 'ViewWishlist']);
});

//! Valuation Routes
Route::post('/valuation/create', [ValuationController::class, 'CreateValuation'])->middleware('user');
Route::get('/valuation/list', [ValuationController::class, 'ListValuations'])->middleware('agent');
Route::get('/valuation/{id}', [ValuationController::class, 'GetValuationDetails'])->middleware('agent');

//! Route for users to submit offers
Route::post('/properties/{property}/offer', [PropertyOfferController::class, 'SubmitOffer'])->middleware('user');
Route::post('/property/edit/{property}/offer', [PropertyOfferController::class, 'EditOffer'])->middleware('user');
Route::get('/my-offers', [PropertyOfferController::class, 'MyOffers'])->middleware('user');
//! Route for agents to view offers on their properties
Route::get('/properties/{property}/offers', [PropertyOfferController::class, 'ViewOffers'])->middleware('agent');

//! Fetch data
Route::get('/agencies', [FetchController::class, 'FetchAgency']);
Route::get('/property-list', [FetchController::class, 'FetchPropertyType']);
Route::get('/garden-types', [FetchController::class, 'FetchGardenType']);
Route::get('/amenities', [FetchController::class, 'FetchAmenities']);
Route::get('/property-offer', [FetchController::class, 'FetchPropertiesWithOffers'])->middleware(['auth.jwt', 'agent']);
Route::get('/user/stats', [FetchController::class, 'GetStats'])->middleware(['auth.jwt', 'agent']);
Route::get('/sold-property-list', [FetchController::class, 'SoldPropertyList'])->middleware(['auth.jwt', 'agent']);
Route::get('/properties-with-valuations', [FetchController::class, 'PropertiesWithValuations'])->middleware(['auth.jwt', 'agent']);
Route::get('/list/property', [FetchController::class, 'ListProperty']);

//! Search & Filter Routes
Route::get('/search-property', [QueryController::class, 'SearchProperty']);
Route::post('/property/filter', [QueryController::class, 'FilterProperties']);

//! Schedule Routes
Route::post('/book-schedule', [ScheduleController::class, 'CreateSchedule']);
Route::post('/schedule/list', [ScheduleController::class, 'ScheduleList']);
Route::get('/schedule/{id}', [ScheduleController::class, 'ShowSpecificSchedule']);

//! Notification Routes
Route::middleware('auth.jwt')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'GetNotifications']);
    Route::post('/notifications/read', [NotificationController::class, 'MarkAsRead']);
});

//! Firebase Token Routes
Route::middleware('auth.jwt')->group(function () {
    Route::post("/firebase/token/add", [FirebaseTokenController::class, "StoreFirebaseToken"]);
    Route::post("/firebase/token/get", [FirebaseTokenController::class, "GetFirebaseToken"]);
    Route::post("/firebase/token/delete", [FirebaseTokenController::class, "DeleteFirebaseToken"]);
});

//! Send otp to phone number
Route::post('/send-sms', [SMSController::class, 'SendSMS']);

//! Message Routes
Route::middleware('auth.jwt')->group(function () {
    Route::get('/messages/{user}', [MessageController::class, 'GetMessages']);
    Route::post('/messages/{user}', [MessageController::class, 'SendMessage']);
    Route::get('/users-with-last-message', [MessageController::class, 'GetUsersWithLastMessage']);
});
