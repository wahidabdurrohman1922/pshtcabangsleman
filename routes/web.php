<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RayonController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AcademicPeriodController;
use App\Http\Controllers\PromotionRequestController;
use App\Http\Controllers\AdminRantingController;
use App\Http\Controllers\OrganizationalUnitController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StudentEcardController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\MaintenanceController;

/*
|--------------------------------------------------------------------------
| SIMASHTER - SINGLE LOGIN
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/login')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login/check-username', [AuthController::class, 'checkUsername'])
        ->middleware('throttle:10,1')
        ->name('login.username-check');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/maintenance', [MaintenanceController::class, 'show'])
    ->name('maintenance.show');

Route::post('/maintenance/donation-intent', [MaintenanceController::class, 'donationIntent'])
    ->middleware('throttle:5,1')
    ->name('maintenance.donation-intent');

Route::middleware(['auth', 'account.active'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
    Route::prefix('dashboard/profile')
        ->name('dashboard.profile.')
        ->controller(AdminProfileController::class)
        ->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
            Route::post('/photo', 'updatePhoto')->name('photo');
            Route::delete('/photo', 'deletePhoto')->name('photo.delete');
        });

    /*
    |--------------------------------------------------------------------------
    | ADMIN CABANG
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin_cabang')
        ->prefix('dashboard/admin-cabang')
        ->name('dashboard.admin-cabang.')
        ->group(function () {

            Route::get('/', [DashboardController::class, 'adminCabang'])->name('index');

            /*
            |--------------------------------------------------------------------------
            | KONFIGURASI WEBSITE
            |--------------------------------------------------------------------------
            */
            Route::prefix('konfigurasi-website')
                ->name('website-settings.')
                ->controller(SystemSettingController::class)
                ->group(function () {
                    Route::post('/logo', 'updateLogo')->name('logo.update');
                    Route::delete('/logo', 'deleteLogo')->name('logo.delete');
                    Route::get('/', 'index')->name('index');
                    Route::put('/identitas', 'updateIdentity')->name('identity.update');
                    Route::put('/tampilan', 'updateAppearance')->name('appearance.update');
                    Route::put('/regional', 'updateRegional')->name('regional.update');
                    Route::put('/maintenance', [MaintenanceController::class, 'update'])
                        ->name('maintenance.update');
                });

            /*
            |--------------------------------------------------------------------------
            | RIWAYAT JURUSAN
            |--------------------------------------------------------------------------
            */
            Route::get('/siswa/riwayat-jurusan', [StudentController::class, 'jurusanHistoryIndex'])
                ->name('siswa.jurusan-history.index');

            Route::post('/siswa/{student}/riwayat-jurusan', [StudentController::class, 'storeJurusanHistory'])
                ->whereNumber('student')
                ->name('siswa.jurusan-history.store');

            /*
            |--------------------------------------------------------------------------
            | AGENDA
            |--------------------------------------------------------------------------
            */
            Route::prefix('agenda')
                ->name('agenda.')
                ->controller(AgendaController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/kalender', 'calendar')->name('calendar');
                    Route::get('/buat', 'create')->name('create');
                    Route::post('/', 'store')->name('store');
                    Route::get('/{agenda}', 'show')->name('show');
                    Route::get('/{agenda}/edit', 'edit')->name('edit');
                    Route::put('/{agenda}', 'update')->name('update');
                    Route::delete('/{agenda}', 'destroy')->name('destroy');
                });

            /*
            |--------------------------------------------------------------------------
            | MANAJEMEN ADMIN RANTING
            |--------------------------------------------------------------------------
            */
            Route::prefix('admin-ranting')
                ->name('admin-ranting.')
                ->controller(AdminRantingController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::post('/', 'store')->name('store');
                    Route::put('/{user}', 'update')->whereNumber('user')->name('update');
                    Route::patch('/{user}/status', 'updateStatus')->whereNumber('user')->name('status');
                    Route::delete('/{user}', 'destroy')->whereNumber('user')->name('destroy');
                });

            /*
            |--------------------------------------------------------------------------
            | WILAYAH / ORGANIZATIONAL UNITS
            |--------------------------------------------------------------------------
            */
            Route::prefix('wilayah')
                ->name('organizational-units.')
                ->group(function () {
                    Route::get('/{type}', [OrganizationalUnitController::class, 'index'])->name('index');
                    Route::get('/{type}/create', [OrganizationalUnitController::class, 'create'])->name('create');
                    Route::post('/{type}', [OrganizationalUnitController::class, 'store'])->name('store');

                    Route::get('/{type}/{organizationalUnit}/edit', [OrganizationalUnitController::class, 'edit'])
                        ->whereNumber('organizationalUnit')
                        ->name('edit');

                    Route::put('/{type}/{organizationalUnit}', [OrganizationalUnitController::class, 'update'])
                        ->whereNumber('organizationalUnit')
                        ->name('update');

                    Route::patch('/{type}/{organizationalUnit}/status', [OrganizationalUnitController::class, 'updateStatus'])
                        ->whereNumber('organizationalUnit')
                        ->name('status');
                });

            /*
            |--------------------------------------------------------------------------
            | PERIODE AKADEMIK
            |--------------------------------------------------------------------------
            */
            Route::get('/academic-periods', [AcademicPeriodController::class, 'index'])
                ->name('academic-periods.index');

            /*
            |--------------------------------------------------------------------------
            | DATA SISWA
            |--------------------------------------------------------------------------
            */
            Route::get('/siswa', [StudentController::class, 'index'])->name('siswa.index');

            Route::get('/siswa/verifikasi-pendaftaran', [StudentController::class, 'verificationIndex'])
                ->name('siswa.verification.index');

            Route::patch('/siswa/verifikasi-pendaftaran/{student}', [StudentController::class, 'verifyRegistration'])
                ->whereNumber('student')
                ->name('siswa.verification.update');

            Route::get('/siswa/tingkatan', [StudentController::class, 'levelManagementIndex'])
                ->name('siswa.levels.index');

            Route::patch('/siswa/tingkatan/{level}/status', [StudentController::class, 'updateLevelStatus'])
                ->whereNumber('level')
                ->name('siswa.levels.status');

            Route::get('/siswa/cetak-all', [StudentController::class, 'printAll'])->name('siswa.print-all');

            Route::get('/siswa/{student}/foto', [StudentController::class, 'photo'])
                ->whereNumber('student')
                ->name('siswa.photo');

            Route::get('/siswa/{student}/dokumen-rekomendasi', [StudentController::class, 'recommendationDocument'])
                ->whereNumber('student')
                ->name('siswa.recommendation-document');

            Route::get('/siswa/create', [StudentController::class, 'create'])->name('siswa.create');
            Route::post('/siswa', [StudentController::class, 'store'])->name('siswa.store');

            Route::get('/siswa/{student}/edit', [StudentController::class, 'edit'])
                ->whereNumber('student')
                ->name('siswa.edit');

            Route::put('/siswa/{student}', [StudentController::class, 'update'])
                ->whereNumber('student')
                ->name('siswa.update');

            Route::delete('/siswa/{student}', [StudentController::class, 'destroy'])
                ->whereNumber('student')
                ->name('siswa.destroy');

            Route::patch('/siswa/{student}/status', [StudentController::class, 'updateStatus'])
                ->whereNumber('student')
                ->name('siswa.status');

            Route::get('/siswa/{student}', [StudentController::class, 'show'])
                ->whereNumber('student')
                ->name('siswa.show');

            /*
            |--------------------------------------------------------------------------
            | RAYON
            |--------------------------------------------------------------------------
            */
            Route::resource('rayons', RayonController::class)
                ->except(['show'])
                ->names('rayons');

            /*
            |--------------------------------------------------------------------------
            | MANAJEMEN HAK AKSES
            |--------------------------------------------------------------------------
            */
            Route::get('/manajemen-hak-akses', [RolePermissionController::class, 'index'])
                ->name('permissions.index');

            Route::put('/manajemen-hak-akses/{role}', [RolePermissionController::class, 'update'])
                ->name('permissions.update');

            /*
            |--------------------------------------------------------------------------
            | KENAIKAN TINGKAT
            |--------------------------------------------------------------------------
            */
            Route::get('/kenaikan-tingkat', [PromotionRequestController::class, 'index'])
                ->name('promotion-requests.index');

            Route::post('/kenaikan-tingkat/{promotionRequest}/approve', [PromotionRequestController::class, 'approve'])
                ->name('promotion-requests.approve');

            Route::post('/kenaikan-tingkat/{promotionRequest}/reject', [PromotionRequestController::class, 'reject'])
                ->name('promotion-requests.reject');

            /*
            |--------------------------------------------------------------------------
            | ABSENSI ADMIN CABANG
            |--------------------------------------------------------------------------
            */
            Route::prefix('absensi')
                ->name('attendance.')
                ->controller(AttendanceController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/sesi/{session}', 'show')->whereNumber('session')->name('show');
                    Route::get('/sesi/{session}/records', 'records')->whereNumber('session')->name('records');
                    Route::post('/agenda/{agenda}/buka', 'open')->whereNumber('agenda')->name('open');
                    Route::patch('/sesi/{session}/tutup', 'close')->whereNumber('session')->name('close');
                    Route::post('/sesi/{session}/scan', 'scan')->whereNumber('session')->name('scan');
                });

            /*
            |--------------------------------------------------------------------------
            | E-KARTU ADMIN CABANG
            |--------------------------------------------------------------------------
            | Admin Cabang dapat melihat, mencetak, dan menerbitkan QR.
            */
            Route::prefix('ecard')
                ->name('ecard.')
                ->controller(StudentEcardController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/siswa/{student}/cetak', 'print')
                        ->whereNumber('student')
                        ->name('print');
                    Route::post('/siswa/{student}/terbitkan', 'issue')
                        ->whereNumber('student')
                        ->name('issue');
                    Route::post('/siswa/{student}/qr', 'storeQrImage')
                        ->whereNumber('student')
                        ->name('qr-store');
                    Route::get('/siswa/{student}/qr', 'qrImage')
                        ->whereNumber('student')
                        ->name('qr-image');
                });
        });

    /*
    |--------------------------------------------------------------------------
    | ADMIN RANTING
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin_ranting')
        ->prefix('dashboard/admin-ranting')
        ->name('dashboard.admin-ranting.')
        ->group(function () {

            Route::get('/', [DashboardController::class, 'adminRanting'])->name('index');

            /*
            |--------------------------------------------------------------------------
            | DATA SISWA - AKSES DIBATASI OLEH CONTROLLER
            |--------------------------------------------------------------------------
            */
            Route::get('/siswa', [StudentController::class, 'index'])->name('siswa.index');
            Route::get('/siswa/cetak-all', [StudentController::class, 'printAll'])->name('siswa.print-all');

            Route::get('/siswa/{student}/foto', [StudentController::class, 'photo'])
                ->whereNumber('student')
                ->name('siswa.photo');

            Route::get('/siswa/{student}/dokumen-rekomendasi', [StudentController::class, 'recommendationDocument'])
                ->whereNumber('student')
                ->name('siswa.recommendation-document');

            Route::get('/siswa/create', [StudentController::class, 'create'])->name('siswa.create');
            Route::post('/siswa', [StudentController::class, 'store'])->name('siswa.store');

            Route::get('/siswa/{student}/edit', [StudentController::class, 'edit'])
                ->whereNumber('student')
                ->name('siswa.edit');

            Route::put('/siswa/{student}', [StudentController::class, 'update'])
                ->whereNumber('student')
                ->name('siswa.update');

            Route::delete('/siswa/{student}', [StudentController::class, 'destroy'])
                ->whereNumber('student')
                ->name('siswa.destroy');

            Route::patch('/siswa/{student}/status', [StudentController::class, 'updateStatus'])
                ->whereNumber('student')
                ->name('siswa.status');

            Route::get('/siswa/{student}', [StudentController::class, 'show'])
                ->whereNumber('student')
                ->name('siswa.show');

            /*
            |--------------------------------------------------------------------------
            | PENGAJUAN KENAIKAN TINGKAT
            |--------------------------------------------------------------------------
            */
            Route::post('/kenaikan-tingkat', [PromotionRequestController::class, 'store'])
                ->name('promotion-requests.store');

            /*
            |--------------------------------------------------------------------------
            | E-KARTU ADMIN RANTING
            |--------------------------------------------------------------------------
            | Hanya melihat dan mencetak; penerbitan QR tetap khusus Admin Cabang.
            */
            Route::prefix('ecard')
                ->name('ecard.')
                ->controller(StudentEcardController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/siswa/{student}/cetak', 'print')
                        ->whereNumber('student')
                        ->name('print');
                    Route::get('/siswa/{student}/qr', 'qrImage')
                        ->whereNumber('student')
                        ->name('qr-image');
                });
        });
});
