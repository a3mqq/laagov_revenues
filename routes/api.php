<?php

use App\Models\Currency;
use App\Models\LandingBill;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\LandingBillController;
use App\Http\Controllers\AirportInboxController;
use App\Http\Controllers\FlightCompanyController;
use App\Http\Controllers\DepartureBillsController;
use App\Http\Controllers\PaymentPledgesController;

Route::get('companies/{id}/airplanes', [AirportController::class, 'get_flight_companies_airplanes']);

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::prefix('inbox')->group(function () {
        Route::get('/', [AirportInboxController::class, 'api_index']);
        Route::post('/', [AirportInboxController::class, 'store']);
        Route::post('/delete', [AirportInboxController::class, 'destroy']);
        Route::get('/statistics', [AirportInboxController::class, 'statistics']);
    });
    Route::prefix('airports')->group(function () {
        Route::get('/', [AirportInboxController::class, 'get_airports']);
        Route::get('/info', [AirportInboxController::class, 'get_airport_info']);
        Route::get('/{id}/users', [AirportInboxController::class, 'get_airports_users']);
    });
    Route::prefix('companies')->group(function () {
        Route::get('/{services}', [AirportController::class, 'api_flight_companies_index']);
    });
    Route::prefix('bills')->group(function () {
        Route::post('/store', [LandingBillController::class, 'store']);
        Route::post('/{landingBill}/update', [LandingBillController::class, 'update']);
        Route::get('/{landingBill}/show', [LandingBillController::class, 'show']);
    });
    Route::prefix('departure')->group(function() {
        Route::get('/costs', [DepartureBillsController::class, 'getCosts']);
        Route::post('/store', [DepartureBillsController::class, 'store']);
        Route::post('/update', [DepartureBillsController::class, 'update']);
        Route::get('/get-elements/{id}', [DepartureBillsController::class, 'getElements']);
    });
    Route::prefix('payment')->group(function() {
        Route::get('/{id}/get', [PaymentPledgesController::class, 'payment_get']);
        Route::post('/store', [PaymentPledgesController::class, 'store']);
        Route::post('/{payment_pledge}/update', [PaymentPledgesController::class, 'update']);
    });

    Route::get('/timing', [AirportController::class, 'timing_airport']);
    Route::get('/getData/{id}/bill', function($id) {
        $bill = LandingBill::findOrFail($id)->load(['flight_company', 'airport', 'airplane.airplane_model', 'airplane']);
        return response($bill);
    });


    Route::get('currencies', function() {
        $currencies = Currency::all();
        return response(['currencies' => $currencies]);
    });
});
