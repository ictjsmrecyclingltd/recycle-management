<?php

use App\Http\Controllers\AuthController;

// Auth
use App\Http\Controllers\BackOffice\ActivityLogController;
use App\Http\Controllers\BackOffice\MediaController;
use App\Http\Controllers\BackOffice\RecycleManagerController;
use App\Http\Controllers\BackOffice\SettingController;
use App\Http\Controllers\BackOffice\UserManagerController;
use App\Http\Controllers\BackOffice\RecycleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;

// Public
use Illuminate\Support\Facades\Route;
use romanzipp\QueueMonitor\Controllers\ShowQueueMonitorController;

Route::get('/', [PageController::class, 'home']);
Route::get('home', [PageController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::prefix('login')->group(function () {
        Route::get('/', [AuthController::class, 'loginForm'])->name('login'); // Default route name
        Route::post('/', [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:3,1');
    });

    Route::prefix('register')->group(function () {
        Route::get('/', [AuthController::class, 'registerForm'])->name('register'); // Default route name
        Route::post('/', [AuthController::class, 'register'])->name('register.submit');
    });

    Route::prefix('forgot-password')->group(function () {
        Route::get('/', [AuthController::class, 'forgetPasswordForm'])->name('forgot-password');
        Route::post('/', [AuthController::class, 'forgotPassword'])->name('forgot-password.submit');
    });

    Route::prefix('password-reset')->group(function () {
        Route::get('{email}/{token}', [AuthController::class, 'resetPasswordForm'])->name('password.reset'); // Default route name
        Route::post('{email}/{token}', [AuthController::class, 'resetPassword'])->name('password.reset.submit');
    });
});

Route::prefix('search')->name('search.')->group(function () {
    // System
    Route::get('per-pages', [SearchController::class, 'perPages'])->name('per-pages');
    Route::get('genders', [SearchController::class, 'genders'])->name('genders');
    Route::get('religions', [SearchController::class, 'religions'])->name('religions');
    Route::get('marital-statuses', [SearchController::class, 'maritalStatuses'])->name('marital-statuses');
    Route::get('media-roles', [SearchController::class, 'mediaRoles'])->name('media-roles');

    Route::get('activity-log-events', [SearchController::class, 'activityLogEvents'])->name('activity-log-events');
    Route::get('activity-log-subject-types', [SearchController::class, 'activityLogSubjectTypes'])->name('activity-log-subject-types');

    Route::get('app-environments', [SearchController::class, 'appEnvironments'])->name('app-environments');
    Route::get('sesion-drivers', [SearchController::class, 'sessionDrivers'])->name('session-drivers');
    Route::get('mail-mailers', [SearchController::class, 'mailMailers'])->name('mail-mailers');
    Route::get('mail-encryptions', [SearchController::class, 'mailEncryptions'])->name('mail-encryptions');
    Route::get('date-time-date-formats', [SearchController::class, 'dateTimeDateFormats'])->name('date-time-date-formats');
    Route::get('date-time-time-formats', [SearchController::class, 'dateTimeTimeFormats'])->name('date-time-time-formats');
    Route::get('media-media-library-media-disks', [SearchController::class, 'mediaMediaLibraryMediaDisks'])->name('media-media-library-media-disks');
    Route::get('log-viewer-date-time-formats', [SearchController::class, 'logViewerDatetimeFormats'])->name('log-viewer-date-time-formats');

    // Model || DB
    Route::get('users', [SearchController::class, 'users'])->name('users');
    Route::get('clients', [SearchController::class, 'clients'])->name('clients');
    Route::get('companies', [SearchController::class, 'companies'])->name('companies');
    Route::get('e-wastes', [SearchController::class, 'eWastes'])->name('e-wastes');
    Route::get('medias', [SearchController::class, 'medias'])->name('medias');

    Route::get('media-models', [SearchController::class, 'mediaModels'])->name('media-models');
    Route::get('media-collections', [SearchController::class, 'mediaCollections'])->name('media-collections');

    //
    Route::get('user/{slugOrId}', [SearchController::class, 'user'])->name('user');
    Route::get('client/{slugOrId}', [SearchController::class, 'client'])->name('client');
    Route::get('company/{slugOrId}', [SearchController::class, 'company'])->name('company');
    Route::get('media-model/{model}/{slugOrId}', [SearchController::class, 'mediaModel'])->name('media-model');
});

Route::middleware('auth')->group(function () {
    Route::prefix('verification')->group(function () {
        Route::get('notice', [AuthController::class, 'emailVerificationNotice'])->name('verification.notice');
        Route::post('resend', [AuthController::class, 'emailVerificationResend'])->name('verification.resend');
        Route::get('verification/{id}/{hash}', [AuthController::class, 'emailVerification'])->middleware('signed')->name('verification.verify'); // Default route name
    });

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->prefix('auth-user')->name('auth-user.')->group(function () {
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('index', [AuthController::class, 'dashboard'])->name('index');
    });

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('index', [AuthController::class, 'profileIndex'])->name('index');
        Route::patch('update', [AuthController::class, 'profileUpdate'])->name('update');
    });

    Route::prefix('account')->name('account.')->group(function () {
        Route::get('index', [AuthController::class, 'accountIndex'])->name('index');
        Route::patch('update', [AuthController::class, 'accountUpdate'])->name('update');
    });
});

Route::prefix('back-office')->name('back-office.')->group(function () {

    Route::prefix('medias')->name('medias.')->group(function () {
        Route::get('/', [MediaController::class, 'index'])->name('index');
        Route::get('add', [MediaController::class, 'add'])->name('add');
        Route::get('details/{slug}', [MediaController::class, 'details'])->name('details');
        Route::get('edit/{slug}', [MediaController::class, 'edit'])->name('edit');

        Route::post('save', [MediaController::class, 'save'])->name('save');
        Route::patch('update/{slug}', [MediaController::class, 'update'])->name('update');
        Route::delete('delete/{slug}', [MediaController::class, 'delete'])->name('delete');
    });

    Route::prefix('recycles')->name('recycles.')->group(function () {
        Route::prefix('metal-compositions')->name('metal-compositions.')->group(function () {
            Route::get('/', [RecycleController::class, 'metalCompositionIndex'])->name('index');
            Route::get('details/{slug}', [RecycleController::class, 'metalCompositionDetails'])->name('details');
        });
    });

    Route::prefix('recycle-manager')->name('recycle-manager.')->group(function () {
        Route::get('/', [RecycleManagerController::class, 'index'])->name('index');

        Route::prefix('companies')->name('companies.')->group(function () {
            Route::get('/', [RecycleManagerController::class, 'companyIndex'])->name('index');
            Route::get('create', [RecycleManagerController::class, 'companyCreate'])->name('create');
            Route::get('edit/{slug}', [RecycleManagerController::class, 'companyEdit'])->name('edit');
            Route::get('details/{slug}', [RecycleManagerController::class, 'companyDetails'])->name('details');

            Route::post('save', [RecycleManagerController::class, 'companySave'])->name('save');
            Route::patch('update/{slug}', [RecycleManagerController::class, 'companyUpdate'])->name('update');
            Route::delete('delete/{slug}', [RecycleManagerController::class, 'companyDelete'])->name('delete');
            Route::patch('active/{slug}', [RecycleManagerController::class, 'companyActive'])->name('active');
            Route::patch('inactive/{slug}', [RecycleManagerController::class, 'companyInactive'])->name('inactive');

            Route::prefix('{companySlug}')->group(function () {
                Route::prefix('e-wastes')->name('e-wastes.')->group(function () {
                    Route::get('/', [RecycleManagerController::class, 'eWasteIndex'])->name('index');
                    Route::get('create', [RecycleManagerController::class, 'eWasteCreate'])->name('create');
                    Route::get('edit/{slug}', [RecycleManagerController::class, 'eWasteEdit'])->name('edit');
                    Route::get('details/{slug}', [RecycleManagerController::class, 'eWasteDetails'])->name('details');

                    Route::post('save', [RecycleManagerController::class, 'eWasteSave'])->name('save');
                    Route::patch('update/{slug}', [RecycleManagerController::class, 'eWasteUpdate'])->name('update');
                    Route::delete('delete/{slug}', [RecycleManagerController::class, 'eWasteDelete'])->name('delete');
                    Route::patch('active/{slug}', [RecycleManagerController::class, 'eWasteActive'])->name('active');
                    Route::patch('inactive/{slug}', [RecycleManagerController::class, 'eWasteInactive'])->name('inactive');
                });

                Route::prefix('clients')->name('clients.')->group(function () {
                    Route::get('/', [RecycleManagerController::class, 'clientIndex'])->name('index');
                    Route::get('create', [RecycleManagerController::class, 'clientCreate'])->name('create');
                    Route::get('edit/{slug}', [RecycleManagerController::class, 'clientEdit'])->name('edit');
                    Route::get('details/{slug}', [RecycleManagerController::class, 'clientDetails'])->name('details');

                    Route::post('save', [RecycleManagerController::class, 'clientSave'])->name('save');
                    Route::patch('update/{slug}', [RecycleManagerController::class, 'clientUpdate'])->name('update');
                    Route::delete('delete/{slug}', [RecycleManagerController::class, 'clientDelete'])->name('delete');
                    Route::patch('active/{slug}', [RecycleManagerController::class, 'clientActive'])->name('active');
                    Route::patch('inactive/{slug}', [RecycleManagerController::class, 'clientInactive'])->name('inactive');
                });
            });
        });

        Route::prefix('metal-compositions')->name('metal-compositions.')->group(function () {
            Route::get('/', [RecycleManagerController::class, 'metalCompositionIndex'])->name('index');
            Route::get('create', [RecycleManagerController::class, 'metalCompositionCreate'])->name('create');
            Route::get('edit/{slug}', [RecycleManagerController::class, 'metalCompositionEdit'])->name('edit');
            Route::get('details/{slug}', [RecycleManagerController::class, 'metalCompositionDetails'])->name('details');

            Route::post('save', [RecycleManagerController::class, 'metalCompositionSave'])->name('save');
            Route::patch('update/{slug}', [RecycleManagerController::class, 'metalCompositionUpdate'])->name('update');
            Route::delete('delete/{slug}', [RecycleManagerController::class, 'metalCompositionDelete'])->name('delete');
            Route::patch('active/{slug}', [RecycleManagerController::class, 'metalCompositionActive'])->name('active');
            Route::patch('inactive/{slug}', [RecycleManagerController::class, 'metalCompositionInactive'])->name('inactive');

            Route::prefix('{metalCompositionSlug}')->group(function () {
                Route::prefix('metal-composition-items')->name('metal-composition-items.')->group(function () {
                    Route::get('/', [RecycleManagerController::class, 'metalCompositionItemIndex'])->name('index');
                    Route::get('create', [RecycleManagerController::class, 'metalCompositionItemCreate'])->name('create');
                    Route::get('edit/{slug}', [RecycleManagerController::class, 'metalCompositionItemEdit'])->name('edit');
                    Route::get('details/{slug}', [RecycleManagerController::class, 'metalCompositionItemDetails'])->name('details');

                    Route::post('save', [RecycleManagerController::class, 'metalCompositionItemSave'])->name('save');
                    Route::patch('update/{slug}', [RecycleManagerController::class, 'metalCompositionItemUpdate'])->name('update');
                    Route::delete('delete/{slug}', [RecycleManagerController::class, 'metalCompositionItemDelete'])->name('delete');

                    Route::prefix('sync')->name('sync.')->group(function () {
                        Route::post('save', [RecycleManagerController::class, 'metalCompositionItemSyncSave'])->name('save');
                        Route::patch('update/{slug}', [RecycleManagerController::class, 'metalCompositionItemSyncUpdate'])->name('update');
                        Route::delete('delete/{slug}', [RecycleManagerController::class, 'metalCompositionItemSyncDelete'])->name('delete');
                    });

                });
            });

        });
    });

    Route::prefix('user-manager')->name('user-manager.')->group(function () {
        Route::get('/', [UserManagerController::class, 'index'])->name('index');
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserManagerController::class, 'userIndex'])->name('index');
            Route::get('create', [UserManagerController::class, 'userCreate'])->name('create');
            Route::get('edit/{slug}', [UserManagerController::class, 'userEdit'])->name('edit');
            Route::get('details/{slug}', [UserManagerController::class, 'userDetails'])->name('details');

            Route::post('save', [UserManagerController::class, 'save'])->name('userSave');
            Route::patch('update/{slug}', [UserManagerController::class, 'userUpdate'])->name('update');
            Route::delete('delete/{slug}', [UserManagerController::class, 'userDelete'])->name('delete');
            Route::patch('active/{slug}', [UserManagerController::class, 'userActive'])->name('active');
            Route::patch('inactive/{slug}', [UserManagerController::class, 'userInactive'])->name('inactive');
        });
    });

    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('index', [ActivityLogController::class, 'index'])->name('index');

        Route::get('details/{slug}', [ActivityLogController::class, 'details'])->name('details');
        Route::get('{modelSlug}/show-all/{recordSlug}', [ActivityLogController::class, 'indexForModel'])->name('show-all');

        Route::delete('delete', [ActivityLogController::class, 'delete'])->name('delete');
    });

    Route::prefix('queue-monitor')->name('queue-monitor.')->middleware('auth')->group(function () {
        Route::get('/', ShowQueueMonitorController::class)->name('index');
    });

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');

        Route::get('edit/{slug}', [SettingController::class, 'settingEdit'])->name('edit');
        Route::post('save/{slug}', [SettingController::class, 'settingSave'])->name('save');

        Route::prefix('queue')->name('queue.')->group(function () {
            Route::get('start', [SettingController::class, 'queueStart'])->name('start');
            Route::get('restarted', [SettingController::class, 'queueReStart'])->name('restart');
            Route::get('clear', [SettingController::class, 'queueClear'])->name('clear');
            Route::get('flush', [SettingController::class, 'queueFlush'])->name('flush');

            Route::prefix('monitor')->name('monitor.')->group(function () {
                Route::get('stale', [SettingController::class, 'queueMonitorStale'])->name('stale');
                Route::get('purge', [SettingController::class, 'queueMonitorPurge'])->name('purge');
            });
        });

        Route::prefix('media')->name('media.')->group(function () {
            Route::get('storage-link-generate', [SettingController::class, 'storageLinkGenerate'])->name('storage-link-generate');
        });

        Route::prefix('robots-txt')->name('robots-txt.')->group(function () {
            Route::get('edit', [SettingController::class, 'robotsTxtEdit'])->name('edit');
            Route::post('save', [SettingController::class, 'robotsTxtSave'])->name('save');
        });

        Route::prefix('ads-txt')->name('ads-txt.')->group(function () {
            Route::get('edit', [SettingController::class, 'adsTxtEdit'])->name('edit');
            Route::post('save', [SettingController::class, 'adsTxtSave'])->name('save');
        });
    });
});
