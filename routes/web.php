<?php

use App\Http\Controllers;
use App\Http\Middleware\HasRoleAdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', Controllers\HomeController::class)->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Controllers\DashboardController::class)->name('dashboard');

    Route::get('/profile', [Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    //HISTORIES
    Route::get('histories/bus', [Controllers\HistoryController::class, 'busHistory'])->name('histories.bus');
    Route::get('histories/mobile-credit', [Controllers\HistoryController::class, 'mobileCreditHistory'])->name('histories.mobile-credit');
    Route::get('histories/mobile-data', [Controllers\HistoryController::class, 'mobileDataHistory'])->name('histories.mobile-data');
    Route::get('histories/electricity-token', [Controllers\HistoryController::class, 'electricityTokenHistory'])->name('histories.electricity-token');
    Route::get('histories/train', [Controllers\HistoryController::class, 'trainHistory'])->name('histories.train');

    //BUS
    Route::prefix('bus-bookings')
        ->controller(Controllers\Bus\BusBookingController::class)
        ->name('bus-bookings.')
        ->group(function() {
            
            Route::get('/booking', 'booking')->name('booking');
            Route::get('/{busSchedule}/confirm', 'confirm')->name('confirm');
            Route::post('/{busBooking}/cancel', 'cancel')->name('cancel');
            Route::get('/{busBooking}/receipt', 'receipt')->name('receipt');
        }
    );

    //MOBILE CREDIT
    Route::get('mobile-credit/mobile-topups/order', [Controllers\MobileCredit\MobileTopupController::class, 'order'])->name('mobile-topups.order');
    Route::post('mobile-credit/mobile-topups/confirm', [Controllers\MobileCredit\MobileTopupController::class, 'confirm'])->name('mobile-topups.confirm');
    Route::get('mobile-credit/mobile-topups/{mobileTopup}/receipt', [Controllers\MobileCredit\MobileTopupController::class, 'receipt'])->name('mobile-topups.receipt');

    //MOBILE DATA 
    Route::get('mobile-data/data-topups/order', [Controllers\MobileData\DataTopupController::class, 'order'])->name('data-topups.order');
    Route::post('mobile-data/data-topups/confirm', [Controllers\MobileData\DataTopupController::class, 'confirm'])->name('data-topups.confirm');
    Route::get('mobile-data/data-topups/{dataTopup}/receipt', [Controllers\MobileData\DataTopupController::class, 'receipt'])->name('data-topups.receipt');

    //ELECTRICITY TOKEN
    Route::get('electricity-token/electricity-topups/order', [Controllers\ElectricityToken\ElectricityTopupController::class, 'order'])->name('electricity-topups.order');
    Route::post('electricity-token/electricity-topups/confirm', [Controllers\ElectricityToken\ElectricityTopupController::class, 'confirm'])->name('electricity-topups.confirm');
    Route::get('electricity-token/electricity-topups/{electricityTopup}/receipt', [Controllers\ElectricityToken\ElectricityTopupController::class, 'receipt'])->name('electricity-topups.receipt');

    //TRAIN
    Route::prefix('train-bookings')
        ->controller(Controllers\Train\TrainBookingController::class)
        ->name('train-bookings.')
        ->group(function() {
            
            Route::get('/booking', 'booking')->name('booking');
            Route::get('/{trainSchedule}/confirm', 'confirm')->name('confirm');
            Route::post('/{trainBooking}/cancel', 'cancel')->name('cancel');
            Route::get('/{trainBooking}/receipt', 'receipt')->name('receipt');
        }
    );

    //VOUCHER
    Route::post('vouchers/check', [Controllers\VoucherController::class, 'check'])->name('vouchers.check');

    Route::middleware(HasRoleAdminMiddleware::class)->group(function() {
        //CRUD VOUCHER
        Route::resource('vouchers', Controllers\VoucherController::class);

        //CRUD BUS
        Route::resource('bus', Controllers\Bus\BusController::class);
        Route::resource('bus-routes', Controllers\Bus\BusRouteController::class);
        Route::resource('bus-schedules', Controllers\Bus\BusScheduleController::class);

        Route::post('bus-bookings/{busBooking}/pay', [Controllers\Bus\BusBookingController::class, 'pay'])->name('bus-bookings.pay');
        Route::resource('bus-bookings', Controllers\Bus\BusBookingController::class)->except('store');
        
        //CRUD MOBILE CREDIT
        Route::resource('mobile-credit/providers', Controllers\MobileCredit\ProviderController::class);
        Route::resource('mobile-credit/nominals', Controllers\MobileCredit\NominalController::class);
        Route::resource('mobile-credit/mobile-topups', Controllers\MobileCredit\MobileTopupController::class);

        //CRUD MOBILE DATA
        Route::resource('mobile-data/data-packages', Controllers\MobileData\DataPackageController::class);
        Route::resource('mobile-data/data-topups', Controllers\MobileData\DataTopupController::class);

        //CRUD ELECTRICITY TOKEN
        Route::resource('electricity-token/pln-nominals', Controllers\ElectricityToken\PlnNominalController::class);
        Route::resource('electricity-token/electricity-topups', Controllers\ElectricityToken\ElectricityTopupController::class);

        //CRUD TRAIN
        Route::resource('train', Controllers\Train\TrainController::class);
        Route::resource('stations', Controllers\Train\StationController::class);
        Route::resource('train-schedules', Controllers\Train\TrainScheduleController::class);

        //REPORT
            //BUS
            Route::get('reports/bus', [Controllers\ReportController::class, 'bus'])->name('reports.bus');
            Route::get('reports/bus/export-pdf', [Controllers\ReportController::class, 'busExportPdf'])->name('reports.bus.pdf');
            Route::get('reports/bus/export-excel', [Controllers\ReportController::class, 'busExportExcel'])->name('reports.bus.excel');

            //MOBILE CREDIT
            Route::get('reports/mobile-credit', [Controllers\ReportController::class, 'mobileCredit'])->name('reports.mobile-credit');
            Route::get('reports/mobile-credit/export-pdf', [Controllers\ReportController::class, 'mobileCreditExportPdf'])->name('reports.mobile-credit.pdf');
            Route::get('reports/mobile-credit/export-excel', [Controllers\ReportController::class, 'mobileCreditExportExcel'])->name('reports.mobile-credit.excel');

            //MOBILE DATA
            Route::get('reports/mobile-data', [Controllers\ReportController::class, 'mobileData'])->name('reports.mobile-data');
            Route::get('reports/mobile-data/export-pdf', [Controllers\ReportController::class, 'mobileDataExportPdf'])->name('reports.mobile-data.pdf');
            Route::get('reports/mobile-data/export-excel', [Controllers\ReportController::class, 'mobileDataExportExcel'])->name('reports.mobile-data.excel');

            //ELECTRICITY TOKEN
            Route::get('reports/electricity-token', [Controllers\ReportController::class, 'electricityToken'])->name('reports.electricity-token');
            Route::get('reports/electricity-token/export-pdf', [Controllers\ReportController::class, 'electricityTokenExportPdf'])->name('reports.electricity-token.pdf');
            Route::get('reports/electricity-token/export-excel', [Controllers\ReportController::class, 'electricityTokenExportExcel'])->name('reports.electricity-token.excel');

            //TRAIN
            Route::get('reports/train', [Controllers\ReportController::class, 'train'])->name('reports.train');
            Route::get('reports/train/export-pdf', [Controllers\ReportController::class, 'trainExportPdf'])->name('reports.train.pdf');
            Route::get('reports/train/export-excel', [Controllers\ReportController::class, 'trainExportExcel'])->name('reports.train.excel');

        //ENDREPORT
    });
    //BUS ORDER
        Route::resource('bus-bookings', Controllers\Bus\BusBookingController::class)->only('store');
        Route::get('orders/{busBooking}/confirm', [Controllers\OrderController::class, 'confirm'])->name('orders.confirm');

    //TRAIN ORDER
        Route::resource('train-bookings', Controllers\Train\TrainBookingController::class)->only('store');
        Route::get('orders/train/{trainBooking}/confirm', [Controllers\OrderController::class, 'confirmTrain'])->name('orders.confirm-train');

});

require __DIR__.'/auth.php';
