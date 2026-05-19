<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NupRecordController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\OgiDailyReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubcontSelectController;
use App\Http\Controllers\InlineMawarRecordController;
use App\Http\Controllers\CheckingDailyReportController;
use App\Http\Controllers\PartNoDelimaController;
use App\Http\Controllers\OgiOperatorController;
use App\Http\Controllers\OgiDatabaseController;
use App\Http\Controllers\OgiNupValidationController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OgiCheckingProcessController;
use App\Http\Controllers\DatabaseDelimaController;
use App\Http\Controllers\DelimaNupValidationController;
use App\Http\Controllers\PayrollDelimaController;
use App\Http\Controllers\FinishingDailyReportController;
use App\Http\Controllers\PartNoMawarController;
use App\Http\Controllers\OgiProductivityController;
use App\Models\PeriodHoliday;
use Illuminate\Http\Request;
use Carbon\Carbon;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('nup-records', NupRecordController::class);
Route::post('/nup-records/import', [NupRecordController::class, 'import'])
    ->name('nup-records.import');
Route::resource('operators', OperatorController::class);
Route::resource('ogi-daily-reports', OgiDailyReportController::class);
Route::get('/pilih-subcont', [SubcontSelectController::class, 'index'])->name('select-subcont');
Route::post('/pilih-subcont', [SubcontSelectController::class, 'store'])->name('select-subcont.store');
Route::resource('inline-mawar-records', InlineMawarRecordController::class);
Route::resource('checking-daily-reports', CheckingDailyReportController::class);
Route::get('/ajax/search-nup', [NupRecordController::class, 'searchNup'])
    ->name('ajax.search-nup');
Route::post('/operators/import', [OperatorController::class, 'import'])
    ->name('operators.import');
Route::resource('part-no-delimas', PartNoDelimaController::class);
Route::post('/part-no-delimas/import', [PartNoDelimaController::class, 'import'])
    ->name('part-no-delimas.import');
Route::resource('ogi-operators', OgiOperatorController::class);
Route::post('/ogi-operators/import', [OgiOperatorController::class, 'import'])
    ->name('ogi-operators.import');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
Route::get('/database-ogi', [OgiDatabaseController::class, 'index'])
    ->name('database-ogi.index');
Route::get('/database-ogi/export', [OgiDatabaseController::class, 'export'])
    ->name('database-ogi.export');
Route::get('/validasi-nup-ogi', [OgiNupValidationController::class, 'index'])
    ->name('validasi-nup-ogi.index');
Route::resource('settings', SettingController::class);
Route::post('/settings/{id}/activate', [SettingController::class, 'activate'])
    ->name('settings.activate');
Route::post('/ogi-checking-processes', [OgiCheckingProcessController::class, 'store'])
    ->name('ogi-checking-processes.store');
Route::delete('/ogi-checking-processes/{id}', [OgiCheckingProcessController::class, 'destroy'])
    ->name('ogi-checking-processes.destroy');
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/database-delima', [DatabaseDelimaController::class, 'index'])
    ->name('database-delima.index');
Route::get('/database-delima/export', [DatabaseDelimaController::class, 'export'])
    ->name('database-delima.export');
Route::get('/validasi-nup-delima', [DelimaNupValidationController::class, 'index'])
    ->name('validasi-nup-delima.index');
Route::get('/payroll-delima', [PayrollDelimaController::class, 'index'])
    ->name('payroll-delima.index');
Route::get('/payroll-delima/export-detail', [PayrollDelimaController::class, 'exportDetail'])
    ->name('payroll-delima.export-detail');
Route::get('/payroll-delima/export-rekap', [PayrollDelimaController::class, 'exportRekap'])
    ->name('payroll-delima.export-rekap');
Route::post('/payroll-delima/unlock', [PayrollDelimaController::class, 'unlock'])
    ->name('payroll-delima.unlock');
Route::resource('finishing-daily-reports', FinishingDailyReportController::class);
Route::resource('part-no-mawars', PartNoMawarController::class);
Route::post('/part-no-mawars/import', [PartNoMawarController::class, 'import'])
    ->name('part-no-mawars.import');
Route::get('/ogi-productivity', [OgiProductivityController::class, 'index'])
    ->name('ogi-productivity.index');
Route::post('/period-holidays', function (Request $request) {
    $request->validate([
        'tanggal_libur' => 'required',
        'keterangan' => 'nullable|string',
    ]);

    $tanggal = Carbon::createFromFormat('d-m-y', $request->tanggal_libur)->format('Y-m-d');

    PeriodHoliday::updateOrCreate(
        ['tanggal_libur' => $tanggal],
        ['keterangan' => $request->keterangan]
    );

    return back();
})->name('period-holidays.store');

Route::delete('/period-holidays/{id}', function ($id) {
    PeriodHoliday::findOrFail($id)->delete();

    return back();
})->name('period-holidays.destroy');
Route::get('/ogi-productivity/export', [OgiProductivityController::class, 'export'])
    ->name('ogi-productivity.export');