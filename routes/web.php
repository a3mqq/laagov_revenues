    <?php


    use App\Actions\CalcBill;
    use Carbon\Carbon;
    use App\Models\User;
    use App\Models\Airport;
    use App\Models\Invoice;
    use App\Models\LandingBill;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Auth;
    use App\Models\AirportDayNightTiming;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\HomeController;
    use App\Http\Controllers\UsersController;
    use App\Http\Controllers\ReportController;
    use App\Http\Controllers\AirportController;
    use App\Http\Controllers\BackupsController;
    use App\Http\Controllers\InvoiceController;
    use App\Http\Controllers\AirplanesController;
    use App\Http\Controllers\ModelTypeController;
    use App\Http\Controllers\LandingBillController;
    use App\Http\Controllers\AirportInboxController;
    use App\Http\Controllers\FlightCompanyController;
    use App\Http\Controllers\AirplaneModelsController;
    use App\Http\Controllers\DepartureBillsController;
    use App\Http\Controllers\PaymentPledgesController;
    use App\Http\Controllers\AccontedAmountsController;
    use App\Http\Controllers\DepositReceiptsController;
    use App\Http\Controllers\AirplaneManufacturerController;

    Route::redirect('/', '/login');

    Route::get('/sections', [HomeController::class, 'sections']);
    Auth::routes([
    'register' => false,
    'reset' => true,
    'verify' => false,
    ]);
    Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    return "Cache is cleared";
    });
    Route::group(['middleware' => ['auth', 'rule:airport_user']], function () {
    Route::get('/user', [HomeController::class, 'user_index'])->name('user.index');
    Route::get('/change-password', [HomeController::class, 'change_password'])->name('user.change-password');
    Route::post('/change-password-store', [HomeController::class, 'change_password_store'])->name('user.change-password-store');
    Route::prefix('airports')->name('airports.')->group(function () {
        Route::get('/inbox', [AirportInboxController::class, 'index'])->name('inbox.index');
        Route::get('/add-airplanes', [AirportController::class, 'addAirplanesShow'])->name('add_airplanes_show');
        Route::get('/airplanes', [AirportController::class, 'airplanesIndex'])->name('airplanes_index');
        Route::post('/add-airplanes', [AirportController::class, 'addAirplanes'])->name('add_airplanes');
        Route::delete('/airplanes/{id}/delete', [AirportController::class, 'airplaneDestroy'])->name('airplanes_destroy');
        Route::get('/add-flight-companies', [AirportController::class, 'addflight_companiesShow'])->name('add_flight_companies_show');
        Route::get('/flight-companies', [AirportController::class, 'flight_companiesIndex'])->name('flight_companies_index');
        Route::post('/add-flight-companies', [AirportController::class, 'addflight_companies'])->name('add_flight_companies');
        Route::delete('/flight-companies/{id}/delete', [AirportController::class, 'airplaneFlightCompany'])->name('flight_companies_destroy');
    });
    });
    Route::group(['middleware' => ['auth', 'rule:mng']], function () {
    Route::get('/settings', [Homecontroller::class, 'settings'])->name('settings');
    Route::post('/settings', [Homecontroller::class, 'settings_store'])->name('settings_store');
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::prefix('backups')->name('backups.')->group(function () {
        Route::get('/', [BackupsController::class, 'index'])->name('index');
        Route::post('/store', [BackupsController::class, 'store'])->name('store');
        Route::get('/{backup}/download', [BackupsController::class, 'download'])->name('download');
    });
    Route::resource('/model-types', ModelTypeController::class, ['names' => 'model_types'])->parameters(['' => 'model_type']);
    Route::resource('/users', UsersController::class, ['names' => 'users'])->parameters(['' => 'user']);
    Route::resource('/flight-companies', FlightCompanyController::class, ['names' => 'flight_companies'])->parameters(['' => 'flightCompany']);
    Route::resource('/airplane-manufacturers', AirplaneManufacturerController::class, ['names' => 'airplane_manufacturers'])->parameters(['' => 'airplaneManufacturer']);

    Route::prefix('airports')->name('airports.')->group(function () {
        Route::get('/timing/{airport}', [AirportController::class, 'timing'])->name('timing');
        Route::get('/license/{airport}', [AirportController::class, 'license'])->name('license');
        Route::post('/timing/{airport}', [AirportController::class, 'timing_store'])->name('timing.store');
        Route::resource('/', AirportController::class)->parameters(['' => 'airport']);
    });

    Route::prefix('airplanes')->name('airplanes.')->group(function () {
        Route::resource('/', AirplanesController::class)->parameters(['' => 'airplane']);
    });

    Route::resource('/airplane-models', AirplaneModelsController::class, ['names' => 'airplane_models'])->parameters(['' => 'airplaneModels']);
    });

    Route::group(['middleware' => ['auth']], function () {
    Route::prefix('invoices')->name('invoices.')->group(function () {
        Route::get('/print/{invoice}/short-invoice', [InvoiceController::class, 'shortInvoice'])->name('short_invoice');
        Route::get('/print/{invoice}/detailed-invoice', [InvoiceController::class, 'detailedInvoice'])->name('detailed_invoice');
        Route::resource('/', InvoiceController::class)->parameters(['' => 'invoice']);
    });

    Route::get('departure-bills/statement', [DepartureBillsController::class, 'statement'])->name('departure.statement');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/report', [ReportController::class, 'report'])->name('reports.report');
    Route::get('/landing-bills/statement', [LandingBillController::class, 'statement'])->name('bills.statement');
    Route::get('/landing-bills/create-invoices', [LandingBillController::class, 'createInvoice'])->name('bills.create_invoice');
    Route::get('/landing-bills/{id}/edit-invoices', [LandingBillController::class, 'edit_invoice'])->name('bills.edit_invoice');
    Route::post('/landing-bills/{id}/update-invoices', [LandingBillController::class, 'update_invoices'])->name('bills.update_invoices');
    Route::get('/landing-bills/approve/{bill}', [LandingBillController::class, 'approve'])->name('bills.approve');
    Route::get('/landing-bills/{invoice}/approve', [InvoiceController::class, 'approve'])->name('invoices.approve');

    Route::post('/landing-bills/approves', [LandingBillController::class, 'approves'])->name('bills.approves');
    Route::post('/landing-bills/reject/{bill}', [LandingBillController::class, 'reject'])->name('bills.reject');
    Route::get('/landing-bills/review', [LandingBillController::class, 'review'])->name('bills.review');
    Route::get('/landing-bills/find', [LandingBillController::class, 'find'])->name('landing-bills.find');
    Route::post('/landing-bills/to-mng', [LandingBillController::class, 'to_mng'])->name('landing-bills.to-mng');
    Route::get('/landing-bills/{bill}/destroy', [LandingBillController::class, 'destroy'])->name('landing-bills.destroy');
    Route::resource('/landing-bills', LandingBillController::class, ['names' => 'bills'])->parameters(['' => 'bills']);
    Route::get('/departure-bills/find', [DepartureBillsController::class, 'find'])->name('departure-bills.find');
    Route::post('/departure-bills/to-mng', [DepartureBillsController::class, 'to_mng'])->name('landing-bills.to-mng');
    Route::resource('departure-bills', DepartureBillsController::class);
    Route::get('departure-bills/{id}/print', [DepartureBillsController::class, 'print'])->name('departure.print');
    Route::get('departure-bills/{id}/approve', [DepartureBillsController::class, 'approve'])->name('departure.approve');
    Route::get('departure-bills/{id}/destroy', [DepartureBillsController::class, 'destroy'])->name('departure.destroy');
    Route::post('departure-bills/approve', [DepartureBillsController::class, 'approves'])->name('departure.approves');
    Route::post('departure-bills/{id}/reject', [DepartureBillsController::class, 'reject'])->name('departure.reject');
    Route::get('/deposit-receipts/statement', [DepositReceiptsController::class, 'statement'])->name('deposit_receipts.statement');
    Route::get('/deposit-receipts/del', [DepositReceiptsController::class, 'destroy'])->name('deposit_receipts_del');
    Route::get('/deposit-receipts/{id}/show', [DepositReceiptsController::class, 'show'])->name('deposit_receipts.show');
    Route::get('/deposit-receipts/print/{id}', [DepositReceiptsController::class, 'print'])->name('deposit_receipts.print');
    Route::get('/deposit-receipts/{id}/edit', [DepositReceiptsController::class, 'edit'])->name('deposit_receipts.edit');
    Route::get('/deposit-receipts/find', [DepositReceiptsController::class, 'find'])->name('deposit-receipts.find');
    Route::post('/deposit-receipts/{id}/change-request', [DepositReceiptsController::class, 'change_request'])->name('deposit-receipts.change-request');
    Route::resource('/deposit-receipts', DepositReceiptsController::class, ['names' => 'deposit_receipts'])->parameters(['' => 'depositReceipts']);
    Route::get('/payment-pledges/statement', [PaymentPledgesController::class, 'statement'])->name('payment_pledges.statement');
    Route::get('/payment-pledges/find', [PaymentPledgesController::class, 'find'])->name('payment-pledges.find');
    Route::resource('/payment-pledges', PaymentPledgesController::class, ['names' => 'payment_pledges'])->parameters(['' => 'paymentPledges']);
    Route::resource('/acconted-amounts', AccontedAmountsController::class, ['names' => 'acconted_amounts'])->parameters(['' => 'accontedAmounts']);
    Route::get('payment-pledges/{id}/approve', [PaymentPledgesController::class, 'approve'])->name('payment.approve');
    Route::post('payment-pledges/{id}/reject', [PaymentPledgesController::class, 'reject'])->name('payment.reject');
    Route::post('payment-pledges/approves', [PaymentPledgesController::class, 'approves'])->name('payment.approves');
    Route::post('bills-handler', [LandingBillController::class, 'handler']);
    Route::post('departure-bills-handler', [DepartureBillsController::class, 'handler']);
    Route::post('payment-pledges-handler', [PaymentPledgesController::class, 'handler']);
    Route::post('/landing-bills/{id}/change-request', [LandingBillController::class, 'change_request']);
    Route::post('/payment-pledges/{id}/change-request', [PaymentPledgesController::class, 'change_request']);
    Route::post('/departure-bills/{id}/change-request', [DepartureBillsController::class, 'change_request']);
    });

    Route::get('/generate-months', function() {
    DB::table('airport_day_night_timings')->delete();
    $airports = Airport::all();
    foreach($airports as $airport) {
        for ($i = 1; $i <= 12; $i++) {
            $day_night_timing = new AirportDayNightTiming();
            $day_night_timing->month = $i;
            $day_night_timing->airport_id = $airport->id;
            $day_night_timing->first_half_sun_rise = '06:00';
            $day_night_timing->first_half_sun_set = '18:00';
            $day_night_timing->second_half_sun_rise = '06:00';
            $day_night_timing->second_half_sun_set = '18:00';
            $day_night_timing->save();
        }
    }
    });

    Route::get('/fixes', function() {
    function clacDays($hours, $minutes) {
        $totalMinutes = $hours * 60 + $minutes;
        $totalHours = ceil($totalMinutes / 60);
        $totalDays = ceil($totalHours / 24);
        $result = $totalHours - 12 > 24 ? $totalDays : 1;
        return $result;
    }

    $landingBills = LandingBill::where('type', 'bill')->get();
    foreach($landingBills as $bill) {
        $arrival = Carbon::parse(strtotime($bill->arrival_time . " " . $bill->arrival_hour . ":" . $bill->arrival_minute));
        $departure = Carbon::parse(strtotime($bill->departure_time . " " . $bill->departure_hour . ":" . $bill->departure_minute));
        $totalDuration = $departure->diff($arrival);
        $days = (int)$totalDuration->format('%d') * 24;
        $hours = (int)$totalDuration->format('%h') + (int) $days;
        $minutes = (int)$totalDuration->format('%i');
        $bill->total_hours = $hours;
        $bill->total_minutes = $minutes;
        $bill->overnight_fee = 0;
        $bill->save();

        // over night fees
        $totalHours = (int) $bill->total_hours;
        if($totalHours - 12 == 0) {
            if($bill->total_minutes >= 1 ) {
                $totalHours = $totalHours + 1;
            }
        }
        
        if($totalHours - 12 > 0 ) {
            $weight = $bill->airplane ? $bill->airplane->airplane_model->weight : (float) $bill->airplane_weight;
            $total = 0;
            
            if ($weight > 150) {
                $total += ($weight - 150) * 4;
                $weight -= $weight - 150;
            }
            
            if ($weight >= 75) {
                $total += ($weight - 75) * 5;
                $weight -= $weight - 75;
            }
            
            if ($weight >= 25) {
                $total += ($weight - 25) * 6;
                $weight -= $weight - 25;
            }
            if ($weight > 0) {
                $total += $weight * 7;
            }
            
            $total *= $days ? (int)clacDays($bill->total_hours, $bill->total_minutes)  : 1;

            if ($total < 100) {
                $total = 100;
            }
            
            $fee = floatval($total);
        } else {
            $fee = 0;
        }

        $bill->overnight_fee = $fee;
        $bill->save();
    }
    });

    Route::get('/calc-totals', function() {
    $bills = LandingBill::where('type', 'bill')->get();
    foreach($bills as $bill) {
        $weight = $bill->airplane ? $bill->airplane->airplane_model->weight : (float) $bill->airplane_weight;
        if ($weight > 2.5) {
            $total = 0;
            $total =
                floatval($bill->landing_fee) +
                floatval($bill->navigation_fee) +
                floatval($bill->dayLight_fee) +
                floatval($bill->morning_light_fee) +
                floatval($bill->sky_walkfee) +
                floatval($bill->sky_walkPower_fee) +
                floatval($bill->parking_fee) +
                floatval($bill->vip_parking_fee) +
                floatval($bill->waiting_fee) +
                floatval($bill->overnight_fee) +
                floatval($bill->ground_guidance_service_Fee) +
                floatval($bill->firefighting_service_fee);

            $total -= $bill->discount;
            $bill->total = (float) $total;
            $bill->full_total = floatval($total);
            if ($total > 0 && $bill->usd_exchange_rate > 0) {
                $bill->usd_total = floatval($bill->full_total) / floatval($bill->usd_exchange_rate);
                $bill->usd_total = floatval($bill->usd_total);
            } else {
                $bill->usd_total = 0;
            }
            }

            $bill->save();
    }
    });

    Route::get('/update-navigation', function() {
    $bills = LandingBill::where('type', 'bill')->with('airport')->get();
    foreach($bills as $bill) {
        $airport_months = $bill->airport->times;
        $month = $airport_months->whereIn('month', [date('m', strtotime($bill->departure_time)), date('m', strtotime($bill->arrival_time))])->first();
        $first = [$month->first_half_sun_set, $month->first_half_sun_rise];
        $second = [$month->second_half_sun_set, $month->second_half_sun_rise];
        
        $hours_number_departure = date('h', strtotime($bill->departure_time));
        $hours_number_arrival = date('h', strtotime($bill->departure_time));

        $day_number_departure = date('d', strtotime($bill->departure_time));
        $day_number_arrival = date('h', strtotime($bill->departure_time));


        if($day_number_departure >= 15 || $day_number_arrival >= 15 ) {
            $start_hour = $first[0];
            $end_hour = $first[1];
        }else{
            $start_hour = $second[0];
            $end_hour = $second[1];
        }


        if ((int) date('h', strtotime($start_hour)) - 1 == $hours_number_departure || (int) date('h', strtotime($start_hour)) - 1 == $hours_number_arrival) {
            if ((int) date('h', strtotime($bill->departure_time)) >= 1) {
                $hours_number_departure = (int) $hours_number_departure + 1;
                }
                
                if ((int) date('h', strtotime($bill->arrival_time)) >= 1) {
                $hours_number_arrival = (int) $hours_number_arrival + 1;
                }
        }
        
        if ($hours_number_departure < (int) date('h', strtotime($end_hour)) || $hours_number_arrival < (int) date('h', strtotime($end_hour))) {
            if ((int) date('h', strtotime($bill->departure_time)) >= 1) {
                $hours_number_departure = (int) $hours_number_departure + 1;
                }
                
                if ((int) date('h', strtotime($bill->arrival_time)) >= 1) {
                $hours_number_arrival = (int) $hours_number_arrival + 1;
                }
        }



        if (
            ($hours_number_departure < (int) date('h', strtotime($end_hour)) ||
            $hours_number_departure >= (int) date('h', strtotime($start_hour)))

            ||

            ($hours_number_arrival < (int) date('h', strtotime($end_hour)) ||
            $hours_number_arrival >= (int) date('h', strtotime($start_hour)))


            ) {

            $fee = number_format((float)($bill->landing_fee / 4), 3);
            } else {
            $fee = 0;
            }

            $bill->navigation_fee = $fee;
            $bill->save();
    }
    });

    Route::get('/new-update', function() {
    $payments = LandingBill::where('type', 'payment')->whereNull('total_hours')->get();
    foreach($payments as $bill) {
        $arrival = Carbon::parse(strtotime($bill->arrival_time . " " . $bill->arrival_hour . ":" . $bill->arrival_minute));
        $departure = Carbon::parse(strtotime($bill->departure_time . " " . $bill->departure_hour . ":" . $bill->departure_minute));
        $totalDuration = $departure->diff($arrival);
        $days = (int)$totalDuration->format('%d') * 24;
        $hours = (int)$totalDuration->format('%h') + (int) $days;
        $minutes = (int)$totalDuration->format('%i');
        $bill->total_hours = $hours;
        $bill->total_minutes = $minutes;
        $bill->save();
    }
    });
