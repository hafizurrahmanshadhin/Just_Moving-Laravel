<?php

use App\Http\Controllers\Web\Backend\AagentController;
use App\Http\Controllers\Web\Backend\AgencyController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\GardenTypeController;
use App\Http\Controllers\Web\Backend\PropertyTypeController;
use App\Http\Controllers\Web\Backend\Settings\DynamicPageController;
use App\Http\Controllers\Web\Backend\Settings\MailSettingController;
use App\Http\Controllers\Web\Backend\Settings\ProfileController;
use App\Http\Controllers\Web\Backend\Settings\StripeSettingController;
use App\Http\Controllers\Web\Backend\Settings\SystemSettingController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //! Route for AgencyController Backend
    Route::controller(AgencyController::class)->group(function () {
        Route::get('/agency', 'index')->name('agency.index');
        Route::get('/agency/create', 'create')->name('agency.create');
        Route::post('/agency/store', 'store')->name('agency.store');
        Route::get('/agency/edit/{id}', 'edit')->name('agency.edit');
        Route::put('/agency/update/{id}', 'update')->name('agency.update');
        Route::post('/agency/status/{id}', 'status')->name('agency.status');
        Route::delete('/agency/destroy/{id}', 'destroy')->name('agency.destroy');
    });

    //! Route for AgentController Backend
    Route::controller(AagentController::class)->group(function () {
        Route::get('/agent', 'index')->name('agent.index');
        Route::get('/agent/create', 'create')->name('agent.create');
        Route::post('/agent/store', 'store')->name('agent.store');
        Route::get('/agent/edit/{id}', 'edit')->name('agent.edit');
        Route::put('/agent/update/{id}', 'update')->name('agent.update');
        Route::post('/agent/status/{id}', 'status')->name('agent.status');
        Route::delete('/agent/destroy/{id}', 'destroy')->name('agent.destroy');
    });

    // !Route for ProfileController
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'index')->name('profile.setting');
        Route::post('/update-profile', 'UpdateProfile')->name('update.profile');
        Route::post('/update-profile-password', 'UpdatePassword')->name('update.Password');
        Route::post('/update-profile-picture', 'UpdateProfilePicture')->name('update.profile.picture');
    });

    //! Route for SystemSettingController Backend
    Route::controller(SystemSettingController::class)->group(function () {
        Route::get('/system-setting', 'index')->name('system.index');
        Route::post('/system-setting', 'update')->name('system.update');
    });

    //!Route for DynamicPageController
    Route::controller(DynamicPageController::class)->group(function () {
        Route::get('/dynamic-page', 'index')->name('dynamic_page.index');
        Route::get('/dynamic-page/create', 'create')->name('dynamic_page.create');
        Route::post('/dynamic-page/store', 'store')->name('dynamic_page.store');
        Route::get('/dynamic-page/edit/{id}', 'edit')->name('dynamic_page.edit');
        Route::post('/dynamic-page/update/{id}', 'update')->name('dynamic_page.update');
        Route::delete('/dynamic-page/delete/{id}', 'destroy')->name('dynamic_page.destroy');
        Route::get('/dynamic-page/status/{id}', 'status')->name('dynamic_page.status');
    });

    //! Route for MailSettingController
    Route::controller(MailSettingController::class)->group(function () {
        Route::get('/mail-setting', 'index')->name('mail.setting');
        Route::post('/mail-setting', 'update')->name('mail.update');
    });

    //! Route for StripeSettingController
    Route::controller(StripeSettingController::class)->group(function () {
        Route::get('/stripe-setting', 'index')->name('stripe.index');
        Route::post('/stripe-setting', 'update')->name('stripe.update');
    });
});

Route::middleware('role:agency')->group(function () {
    //! Route for PropertyTypeController
    Route::controller(PropertyTypeController::class)->group(function () {
        Route::get('/proper-type', 'index')->name('proper-type.index');
        Route::post('/proper-type/store', 'store')->name('proper-type.store');
        Route::get('/proper-type/edit/{id}', 'edit')->name('proper-type.edit');
        Route::put('/proper-type/update/{id}', 'update')->name('proper-type.update');
        Route::get('/proper-type/status/{id}', 'status')->name('proper-type.status');
        Route::delete('/proper-type/destroy/{id}', 'destroy')->name('proper-type.destroy');
    });

    //! Route for GardenTypeController
    Route::controller(GardenTypeController::class)->group(function () {
        Route::get('/garden-type', 'index')->name('garden-type.index');
        Route::post('/garden-type/store', 'store')->name('garden-type.store');
        Route::get('/garden-type/edit/{id}', 'edit')->name('garden-type.edit');
        Route::put('/garden-type/update/{id}', 'update')->name('garden-type.update');
        Route::get('/garden-type/status/{id}', 'status')->name('garden-type.status');
        Route::delete('/garden-type/destroy/{id}', 'destroy')->name('garden-type.destroy');
    });
});

Route::middleware('role:admin,agency')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //! Route for AgentController Backend
    Route::controller(AagentController::class)->group(function () {
        Route::get('/agent', 'index')->name('agent.index');
        Route::get('/agent/create', 'create')->name('agent.create');
        Route::post('/agent/store', 'store')->name('agent.store');
        Route::get('/agent/edit/{id}', 'edit')->name('agent.edit');
        Route::put('/agent/update/{id}', 'update')->name('agent.update');
        Route::post('/agent/status/{id}', 'status')->name('agent.status');
        Route::delete('/agent/destroy/{id}', 'destroy')->name('agent.destroy');
    });

    // !Route for ProfileController
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'index')->name('profile.setting');
        Route::post('/update-profile', 'UpdateProfile')->name('update.profile');
        Route::post('/update-profile-password', 'UpdatePassword')->name('update.Password');
        Route::post('/update-profile-picture', 'UpdateProfilePicture')->name('update.profile.picture');
    });

    //! Route for SystemSettingController Backend
    Route::controller(SystemSettingController::class)->group(function () {
        Route::get('/system-setting', 'index')->name('system.index');
        Route::post('/system-setting', 'update')->name('system.update');
    });
});
