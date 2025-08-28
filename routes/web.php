<?php

use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\CustomersController;
use App\Http\Controllers\Admin\DriversController;
use App\Http\Controllers\Admin\ProviderController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\ServiceCategoriesController;
use App\Http\Controllers\Admin\ServicesController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\SpecialAssistanceController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\JobsController;
use App\Http\Controllers\Admin\DriverDocumentsController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\NewReportsController;
use App\Http\Controllers\NewNotificationSettingController;
use App\Http\Controllers\AuditExportController;
use Illuminate\Support\Facades\Route;
use App\Models\ProfileSetting;
use App\Http\Controllers\NotificationController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('admin/login');
});

// Protected audit and admin routes
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(function () {
    Route::get('/audit-logs', [AuditController::class, 'index'])->name('audit.logs');
    Route::get('/{jobapplicant}/edit_link', [DriversController::class, 'editLink'])->name('editlink');
    Route::post('/edit_link_update/{jobapplicant}', [DriversController::class, 'updateLink'])->name('updatelink');
    Route::get('/inactive_services', [DriversController::class, 'InActiveService'])->name('InActiveService');
    Route::post('/cancel_job_created_by_customer_app', [CustomersController::class, 'CancelJobCreatedByCustomerApp'])->name('InActiveService');
});
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::get('storage/{id}/{conversions}/{path?}', function ($id, $conversions, $path = "") {
        // Validate and sanitize path parameters
        $id = filter_var($id, FILTER_VALIDATE_INT);
        $conversions = preg_replace('/[^a-zA-Z0-9_-]/', '', $conversions);

        if ($id === false || empty($conversions)) {
            abort(400, 'Invalid parameters');
        }

        // Additional validation for ID range
        if ($id <= 0 || $id > 999999999) {
            abort(400, 'Invalid ID range');
        }

        $filePath = 'app/media/' . $id . '/' . $conversions;
        if ($path !== "") {
            // Sanitize path to prevent directory traversal
            $path = basename($path); // Only allow filename, no directory traversal

            // Additional validation for filename
            if (strlen($path) > 255 || !preg_match('/^[a-zA-Z0-9._-]+$/', $path)) {
                abort(400, 'Invalid filename');
            }

            $filePath = "app/media/$id/$conversions/$path";
        }

        // Ensure the path is within the allowed directory
        $fullPath = storage_path($filePath);
        $allowedDir = storage_path('app/media/' . $id);

        // Additional security checks
        if (!file_exists($fullPath)) {
            abort(404, 'File not found');
        }

        // Prevent directory traversal using realpath
        $realPath = realpath($fullPath);
        if ($realPath === false || !str_starts_with($realPath, $allowedDir)) {
            abort(404, 'Access denied');
        }

        // Check if it's a file (not a directory)
        if (!is_file($realPath)) {
            abort(404, 'Not a file');
        }

        // Set security headers
        return response()->file($realPath, [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'X-XSS-Protection' => '1; mode=block'
        ]);
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('admin-users')->name('admin-users/')->group(static function () {
            Route::get('/', 'AdminUsersController@index')->name('index');
            Route::get('/create', 'AdminUsersController@create')->name('create');
            Route::post('/', 'AdminUsersController@store')->name('store');
            Route::get('/{adminUser}/impersonal-login', 'AdminUsersController@impersonalLogin')->name('impersonal-login');
            Route::get('/{adminUser}/edit', 'AdminUsersController@edit')->name('edit');
            Route::post('/{adminUser}', 'AdminUsersController@update')->name('update');
            Route::delete('/{adminUser}', 'AdminUsersController@destroy')->name('destroy');
            Route::get('/{adminUser}/resend-activation', 'AdminUsersController@resendActivationEmail')->name('resendActivationEmail');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::get('/profile', 'ProfileController@editProfile')->name('edit-profile');
        Route::post('/profile', 'ProfileController@updateProfile')->name('update-profile');
        Route::get('/password', 'ProfileController@editPassword')->name('edit-password');
        Route::post('/password', 'ProfileController@updatePassword')->name('update-password');
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('customers')->name('customers/')->group(static function () {
            Route::get('/', 'CustomersController@index')->name('index');
            Route::get('/create/{provider?}', 'CustomersController@create')->name('create');
            Route::post('/{provider?}', 'CustomersController@store')->name('store');
            Route::get('/update/{customer}/edit', 'CustomersController@edit')->name('edit');
            Route::post('/update/{customer}/unarchive', 'CustomersController@unarchive')->name('unarchive');
            Route::post('/update/bulk-destroy', 'CustomersController@bulkDestroy')->name('bulk-destroy');
            Route::post('/update/{customer}', 'CustomersController@update')->name('update');
            Route::delete('/update/{customer}', 'CustomersController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('events')->name('events/')->group(static function () {
            Route::get('/', 'EventsController@index')->name('index');
            Route::get('/create', 'EventsController@create')->name('create');
            Route::post('/', 'EventsController@store')->name('store');
            Route::get('/{event}/edit', 'EventsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'EventsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{event}', 'EventsController@update')->name('update');
            Route::delete('/{event}', 'EventsController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('drivers')->name('drivers/')->group(static function () {
            Route::get('/', 'DriversController@index')->name('index');
            Route::get('/create', 'DriversController@create')->name('create');
            Route::post('/', 'DriversController@store')->name('store');
            Route::get('/{driver}/edit', 'DriversController@edit')->name('edit');
            Route::post('/{driver}/unarchive', 'DriversController@unarchive')->name('unarchive');
            Route::post('/bulk-destroy', 'DriversController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{driver}', 'DriversController@update')->name('update');
            Route::delete('/{driver}', 'DriversController@destroy')->name('destroy');
            Route::get('/{driver}/show', 'DriversController@show')->name('show');
            Route::get('/{driver}/view_details', 'DriversController@viewDetails')->name('viewDetails');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('service-categories')->name('service-categories/')->group(static function () {
            Route::get('/', 'ServiceCategoriesController@index')->name('index');
            Route::get('/service-categories-all', 'ServiceCategoriesController@serviceCategoryAll')->name('serviceCategoryAll');
            Route::get('/selected-ids', 'ServiceCategoriesController@getSelectedServiceCategoryIds')->name('getSelectedServiceCategoryIds');
            Route::get('/create', 'ServiceCategoriesController@create')->name('create');
            Route::post('/', 'ServiceCategoriesController@store')->name('store');
            Route::get('/{serviceCategory}/edit', 'ServiceCategoriesController@edit')->name('edit');
            Route::post('/bulk-destroy', 'ServiceCategoriesController@bulkDestroy')->name('bulk-destroy');
            Route::post('/bulk-service-category', [ServiceCategoriesController::class, 'bulkServiceCategory'])->name('bulk-service-category');
            Route::post('/{serviceCategory}', 'ServiceCategoriesController@update')->name('update');
            Route::delete('/{serviceCategory}', 'ServiceCategoriesController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('driver-documents')->name('driver-documents/')->group(static function () {
            Route::get('/', 'DriverDocumentsController@index')->name('index');
            Route::get('/driver-document-all', 'DriverDocumentsController@driverDocumentAll')->name('driverDocumentAll');
            Route::get('/selected-ids', 'DriverDocumentsController@getSelectedDriverDocumentIds')->name('getSelectedDriverDocumentIds');
            Route::get('/create', 'DriverDocumentsController@create')->name('create');
            Route::post('/', 'DriverDocumentsController@store')->name('store');
            Route::get('/{driverDocument}/edit', 'DriverDocumentsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'DriverDocumentsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/bulk-driver-document', [DriverDocumentsController::class, 'bulkDriverDocument'])->name('bulk-driver-document');
            Route::post('/{driverDocument}', 'DriverDocumentsController@update')->name('update');
            Route::delete('/{driverDocument}', 'DriverDocumentsController@destroy')->name('destroy');
        });
    });
    // Route::get('admin/driver-documents/check-expiry/{id}', [DriverDocumentsController::class, 'getDocumentById']);
    Route::get('admin/driver-documents/check-expiry-by-id/{id}', [DriverDocumentsController::class, 'getDocumentById']);
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('drivers/{id}/driver-proofs')->name('driver-proofs/')->group(static function () {
            Route::get('/', 'DriverProofsController@index')->name('index');
            Route::get('/create', 'DriverProofsController@create')->name('create');
            Route::post('/', 'DriverProofsController@store')->name('store');
            Route::get('/{driverProof}/edit', 'DriverProofsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'DriverProofsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{driverProof}', 'DriverProofsController@update')->name('update');
            Route::delete('/{driverProof}', 'DriverProofsController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('promocodes')->name('promocodes/')->group(static function () {
            Route::get('/', 'PromocodesController@index')->name('index');
            Route::get('/create', 'PromocodesController@create')->name('create');
            Route::post('/', 'PromocodesController@store')->name('store');
            Route::get('/{promocode}/edit', 'PromocodesController@edit')->name('edit');
            Route::post('/bulk-destroy', 'PromocodesController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{promocode}', 'PromocodesController@update')->name('update');
            Route::delete('/{promocode}', 'PromocodesController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('services')->name('services/')->group(static function () {
            Route::get('/', 'ServicesController@index')->name('index');
            Route::get('/services-all', 'ServicesController@serviceAll')->name('serviceAll');
            Route::get('/selected-ids', 'ServicesController@getSelectedServiceIds')->name('getSelectedServiceIds');
            Route::get('/create', 'ServicesController@create')->name('create');
            Route::post('/', 'ServicesController@store')->name('store');
            Route::get('/{service}/edit', 'ServicesController@edit')->name('edit');
            Route::post('/bulk-destroy', 'ServicesController@bulkDestroy')->name('bulk-destroy');
            Route::post('/bulk-service', [ServicesController::class, 'bulkService'])->name('bulk-service');
            Route::post('/{service}', 'ServicesController@update')->name('update');
            Route::delete('/{service}', 'ServicesController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('bank-details/{id}')->name('bank-details/')->group(static function () {
            Route::get('/', 'BankDetailsController@index')->name('index');
            Route::get('/create', 'BankDetailsController@create')->name('create');
            Route::post('/', 'BankDetailsController@store')->name('store');
            Route::get('/edit', 'BankDetailsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'BankDetailsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/', 'BankDetailsController@update')->name('update');
            Route::delete('/{bankDetail}', 'BankDetailsController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('banners')->name('banners/')->group(static function () {
            Route::get('/', 'BannersController@index')->name('index');
            Route::get('/create', 'BannersController@create')->name('create');
            Route::post('/', 'BannersController@store')->name('store');
            Route::get('/{banner}/edit', 'BannersController@edit')->name('edit');
            Route::post('/bulk-destroy', 'BannersController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{banner}', 'BannersController@update')->name('update');
            Route::delete('/{banner}', 'BannersController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('transactions')->name('transactions/')->group(static function () {
            Route::get('/', 'TransactionsController@index')->name('index');
            Route::get('/customerwallet', 'TransactionsController@customerwallet')->name('customerwallet');
            Route::get('/driverwallet', 'TransactionsController@driverwallet')->name('driverwallet');
            Route::get('/create', 'TransactionsController@create')->name('create');
            Route::post('/', 'TransactionsController@store')->name('store');
            Route::get('/{transaction}/edit', 'TransactionsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'TransactionsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{transaction}', 'TransactionsController@update')->name('update');
            Route::delete('/{transaction}', 'TransactionsController@destroy')->name('destroy');
            Route::get('/transaction_history', 'TransactionsController@transacionHistory')->name('transacionHistory');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('banner-categories')->name('banner-categories/')->group(static function () {
            Route::get('/', 'BannerCategoriesController@index')->name('index');
            Route::get('/create', 'BannerCategoriesController@create')->name('create');
            Route::post('/', 'BannerCategoriesController@store')->name('store');
            Route::get('/{bannerCategory}/edit', 'BannerCategoriesController@edit')->name('edit');
            Route::post('/bulk-destroy', 'BannerCategoriesController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{bannerCategory}', 'BannerCategoriesController@update')->name('update');
            Route::delete('/{bannerCategory}', 'BannerCategoriesController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('vehicle-categories')->name('vehicle-categories/')->group(static function () {
            Route::get('/', 'VehicleCategoryController@index')->name('index');
            Route::get('/create', 'VehicleCategoryController@create')->name('create');
            Route::post('/', 'VehicleCategoryController@store')->name('store');
            Route::get('/{vehicleCategory}/edit', 'VehicleCategoryController@edit')->name('edit');
            Route::post('/bulk-destroy', 'VehicleCategoryController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{vehicleCategory}', 'VehicleCategoryController@update')->name('update');
            Route::delete('/{vehicleCategory}', 'VehicleCategoryController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('vehicles')->name('vehicles/')->group(static function () {
            Route::get('/', 'VehicleController@index')->name('index');
            Route::get('/create', 'VehicleController@create')->name('create');
            Route::post('/', 'VehicleController@store')->name('store');
            Route::get('/{vehicle}/edit', 'VehicleController@edit')->name('edit');
            Route::post('/{vehicle}/unarchive', 'VehicleController@unarchive')->name('unarchive');
            Route::post('/bulk-destroy', 'VehicleController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{vehicle}', 'VehicleController@update')->name('update');
            Route::delete('/{vehicle}', 'VehicleController@destroy')->name('destroy');
            Route::get('/{vehicle}/show', 'VehicleController@show')->name('show');
            Route::post('vehicle/{vehicle}/approve', [VehicleController::class, 'approve'])->name('vehicle.approve');
            Route::post('vehicle/{vehicle}/reject', [VehicleController::class, 'reject'])->name('vehicle.reject');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('jobs')->name('jobs/')->group(static function () {
            Route::get('/', 'JobsController@index')->name('index');
            Route::get('/create', 'JobsController@create')->name('create');
            Route::post('/', 'JobsController@store')->name('store');
            Route::get('/geocode', 'JobsController@getCoordinates1');
            Route::get('/{job}/edit', 'JobsController@edit')->name('edit');
            Route::post('/{job}/unarchive', 'JobsController@unarchive')->name('unarchive');
            Route::post('/bulk-destroy', 'JobsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{job}', 'JobsController@update')->name('update');
            Route::get('/notification/call', 'JobsController@scheduledtime')->name('scheduledtime');
            Route::get('/data/{providerid}', 'JobsController@data')->name('data');
            Route::get('{job}/edit/data/{category_id?}', 'JobsController@data1')->name('data1');
            Route::get('/servicedata/{serviceid}', 'JobsController@servicedata')->name('servicedata');
            Route::get('edit/data', 'JobsController@servicedata1')->name('servicedata');
            Route::post('updatescheduledjobtime/{job}', 'JobsController@updatescheduledjobtime')->name('updatescheduledjobtime');
            Route::delete('/{job}', 'JobsController@destroy')->name('destroy');
            Route::get('/get-route-id', 'JobsController@getRouteId')->name('get-route-id');
            Route::get('{id}/route', 'JobsController@getRoute')->name('route');
            Route::post('{id}/route', 'JobsController@updateroute')->name('updateroute');
            Route::post('{id}/cancel/job', 'JobsController@canceljob')->name('canceljob');
            Route::post('{id}/complete/job', 'JobsController@completejob')->name('completejob');
        });

        Route::get('jobs/{job}/invoice', [JobsController::class, 'viewInvoice'])->name('admin.jobs.invoice');
        Route::get('invoices/{invoice}/download-invoice', [JobsController::class, 'downloadInvoice']);
    });
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('vendors')->name('vendors/')->group(static function () {
            Route::get('/', 'VendorsController@index')->name('index');
            Route::get('/create', 'VendorsController@create')->name('create');
            Route::get('/create_vendor', 'VendorsController@createVendor')->name('create_vendor');
            Route::post('/', 'VendorsController@store')->name('store');
            Route::post('/store_vendor', 'VendorsController@storeVendor')->name('store_vendor');
            Route::get('/{vendor}/edit', 'VendorsController@edit')->name('edit');
            Route::post('/{vendor}/unarchive', 'VendorsController@unarchive')->name('unarchive');
            Route::get('/{vendor}/edit_vendor', 'VendorsController@editVendor')->name('edit_vendor');
            Route::post('/bulk-destroy', 'VendorsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{vendor}', 'VendorsController@update')->name('update');
            Route::post('/{vendor}/update', 'VendorsController@updateVendor')->name('update_vendor');
            Route::delete('/{vendor}', 'VendorsController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('customer-feedbacks')->name('customer-feedbacks/')->group(static function () {
            Route::get('/', 'CustomerFeedbacksController@index')->name('index');
            Route::get('/create', 'CustomerFeedbacksController@create')->name('create');
            Route::post('/', 'CustomerFeedbacksController@store')->name('store');
            Route::get('/{customerFeedback}/edit', 'CustomerFeedbacksController@edit')->name('edit');
            Route::post('/bulk-destroy', 'CustomerFeedbacksController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{customerFeedback}', 'CustomerFeedbacksController@update')->name('update');
            Route::delete('/{customerFeedback}', 'CustomerFeedbacksController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('driver-feedbacks')->name('driver-feedbacks/')->group(static function () {
            Route::get('/', 'DriverFeedbacksController@index')->name('index');
            Route::get('/create', 'DriverFeedbacksController@create')->name('create');
            Route::post('/', 'DriverFeedbacksController@store')->name('store');
            Route::get('/{driverFeedback}/edit', 'DriverFeedbacksController@edit')->name('edit');
            Route::post('/bulk-destroy', 'DriverFeedbacksController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{driverFeedback}', 'DriverFeedbacksController@update')->name('update');
            Route::delete('/{driverFeedback}', 'DriverFeedbacksController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('pages')->name('pages/')->group(static function () {
            Route::get('/', 'PagesController@index')->name('index');
            Route::get('/create', 'PagesController@create')->name('create');
            Route::post('/', 'PagesController@store')->name('store');
            Route::get('/{page}/edit', 'PagesController@edit')->name('edit');
            Route::post('/bulk-destroy', 'PagesController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{page}', 'PagesController@update')->name('update');
            Route::delete('/{page}', 'PagesController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('emergency-contacts')->name('emergency-contacts/')->group(static function () {
            Route::get('/', 'EmergencyContactsController@index')->name('index');
            Route::get('/create', 'EmergencyContactsController@create')->name('create');
            Route::post('/', 'EmergencyContactsController@store')->name('store');
            Route::get('/{emergencyContact}/edit', 'EmergencyContactsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'EmergencyContactsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{emergencyContact}', 'EmergencyContactsController@update')->name('update');
            Route::delete('/{emergencyContact}', 'EmergencyContactsController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('assistants')->name('assistants/')->group(static function () {
            Route::get('/', 'AssistantsController@index')->name('index');
            Route::get('/create', 'AssistantsController@create')->name('create');
            Route::post('/', 'AssistantsController@store')->name('store');
            Route::get('/{assistant}/edit', 'AssistantsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'AssistantsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{assistant}', 'AssistantsController@update')->name('update');
            Route::delete('/{assistant}', 'AssistantsController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('assistants')->name('assistants/')->group(static function () {
            Route::get('/', 'AssistantController@index')->name('index');
            Route::get('/create', 'AssistantController@create')->name('create');
            Route::post('/', 'AssistantController@store')->name('store');
            Route::get('/{assistant}/edit', 'AssistantController@edit')->name('edit');
            Route::post('/bulk-destroy', 'AssistantController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{assistant}', 'AssistantController@update')->name('update');
            Route::delete('/{assistant}', 'AssistantController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('assistants/{id}/assistant-certificates')->name('assistant-certificates/')->group(static function () {
            Route::get('/', 'AssistantCertificatesController@index')->name('index');
            Route::get('/create', 'AssistantCertificatesController@create')->name('create');
            Route::post('/', 'AssistantCertificatesController@store')->name('store');
            Route::get('/{assistantCertificate}/edit', 'AssistantCertificatesController@edit')->name('edit');
            Route::post('/bulk-destroy', 'AssistantCertificatesController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{assistantCertificate}', 'AssistantCertificatesController@update')->name('update');
            Route::delete('/{assistantCertificate}', 'AssistantCertificatesController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('assistant-feedbacks')->name('assistant-feedbacks/')->group(static function () {
            Route::get('/', 'AssistantFeedbackController@index')->name('index');
            Route::get('/create', 'AssistantFeedbackController@create')->name('create');
            Route::post('/', 'AssistantFeedbackController@store')->name('store');
            Route::get('/{assistantFeedback}/edit', 'AssistantFeedbackController@edit')->name('edit');
            Route::post('/bulk-destroy', 'AssistantFeedbackController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{assistantFeedback}', 'AssistantFeedbackController@update')->name('update');
            Route::delete('/{assistantFeedback}', 'AssistantFeedbackController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('vendors/{id}/vendor-pricings')->name('vendor-pricings/')->group(static function () {
            Route::get('/', 'VendorPricingController@index')->name('index');
            Route::get('/create', 'VendorPricingController@create')->name('create');
            Route::post('/', 'VendorPricingController@store')->name('store');
            Route::get('/{vendorPricing}/edit', 'VendorPricingController@edit')->name('edit');
            Route::post('/bulk-destroy', 'VendorPricingController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{vendorPricing}', 'VendorPricingController@update')->name('update');
            Route::delete('/{vendorPricing}', 'VendorPricingController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('providers')->name('providers/')->group(static function () {
            Route::get('/', 'ProviderController@index')->name('index');
            Route::get('/create', 'ProviderController@create')->name('create');
            Route::post('/', 'ProviderController@store')->name('store');
            Route::get('/{provider}/edit', 'ProviderController@edit')->name('edit');
            Route::post('/bulk-destroy', 'ProviderController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{provider}', 'ProviderController@update')->name('update');
            Route::delete('/{provider}', 'ProviderController@destroy')->name('destroy');
            Route::get('/{provider}/show', 'ProviderController@show')->name('show');
            Route::get('/{provider}/details', 'ProviderController@details')->name('details');
            Route::post('provider/{provider}/approve', [ProviderController::class, 'approve'])->name('approve');
            Route::post('provider/{provider}/reject', [ProviderController::class, 'reject'])->name('reject');
        });
    });
    Route::post('/vendor-pricing/save/{provider}', [ProviderController::class, 'saveVendorPricing'])->name('vendor_pricing_save');

    // Route::post('/vendor-pricing/save', 'ProviderController@saveVendorPricing')->name('vendor_pricing_save');
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('routes')->name('routes/')->group(static function () {
            Route::get('/', 'RouteController@index')->name('index');
            Route::get('/create', 'RouteController@create')->name('create');
            Route::post('/', 'RouteController@store')->name('store');
            Route::get('/{route}/edit', 'RouteController@edit')->name('edit');
            Route::post('/{route}/unarchive', 'RouteController@unarchive')->name('unarchive');
            Route::get('/data/{providerid}', 'RouteController@provideriwisedata')->name('provideriwisedata');
            Route::get('{route}/edit/data/{providerid}', 'RouteController@providerieditwisedata1')->name('provideriwisedata');
            Route::post('/bulk-destroy', 'RouteController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{route}', 'RouteController@update')->name('update');
            Route::delete('/{route}', 'RouteController@destroy')->name('destroy');
            Route::get('/{route}/show', 'RouteController@show')->name('show');
            Route::post('route/{route}/approve', [RouteController::class, 'approve'])->name('route.approve');
            Route::post('route/{route}/reject', [RouteController::class, 'reject'])->name('route.reject');
            Route::get('{id}/check-active-jobs', [RouteController::class, 'checkActiveJobs'])->name('check-active-jobs');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('roles')->name('roles/')->group(static function () {
            Route::get('/', 'RolesController@index')->name('index');
            Route::get('/create', 'RolesController@create')->name('create');
            Route::post('/', 'RolesController@store')->name('store');
            Route::get('/{role}/edit', 'RolesController@edit')->name('edit');
            Route::get('/{role}', 'RolesController@role')->name('rolepermission');
            Route::post('/{role}/rolepermission', 'RolesController@permissioncheck')->name('rolepermission');
            Route::get('/{role}/role_old', 'RolesController@roleNew')->name('rolepermission');
            Route::post('/bulk-destroy', 'RolesController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{role}/rolepermission_old', 'RolesController@permissionCheckOld')->name('permissioncheck_old');
            Route::post('/{role}', 'RolesController@update')->name('update');
            Route::delete('/{role}', 'RolesController@destroy')->name('destroy');
        });
    });
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('permissions')->name('permissions/')->group(static function () {
            Route::get('/', 'PermissionsController@index')->name('index');
            Route::get('/create', 'PermissionsController@create')->name('create');
            Route::post('/', 'PermissionsController@store')->name('store');
            Route::get('/{permission}/edit', 'PermissionsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'PermissionsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{permission}', 'PermissionsController@update')->name('update');
            Route::delete('/{permission}', 'PermissionsController@destroy')->name('destroy');
        });
    });
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('special-assistances')->name('special-assistances/')->group(static function () {
            Route::get('/', 'SpecialAssistanceController@index')->name('index');
            Route::get('/special-assistant-all', 'SpecialAssistanceController@specialAssistantAll')->name('specialAssistantAll');
            Route::get('/selected-ids', 'SpecialAssistanceController@getSelectedSpecialAssistantIds')->name('getSelectedSpecialAssistantIds');
            Route::get('/create', 'SpecialAssistanceController@create')->name('create');
            Route::post('/', 'SpecialAssistanceController@store')->name('store');
            Route::get('/{specialAssistance}/edit', 'SpecialAssistanceController@edit')->name('edit');
            Route::post('/{specialAssistance}/unarchive', 'SpecialAssistanceController@unarchive')->name('unarchive');
            Route::post('/bulk-destroy', 'SpecialAssistanceController@bulkDestroy')->name('bulk-destroy');
            Route::post('/bulk-special-assistant', [SpecialAssistanceController::class, 'bulkSpecialAssistant'])->name('bulk-special-assistant');
            Route::post('/{specialAssistance}', 'SpecialAssistanceController@update')->name('update');
            Route::delete('/{specialAssistance}', 'SpecialAssistanceController@destroy')->name('destroy');
            Route::get('/transferSpecialAssistanceData', 'SpecialAssistanceController@transferSpecialAssistanceData')->name('transferSpecialAssistanceData');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('driver/{id}/driver-availiblities')->name('driver-availiblities/')->group(static function () {
            Route::get('/', 'DriverAvailiblityController@index')->name('index');
            Route::get('/create', 'DriverAvailiblityController@create')->name('create');
            Route::post('/', 'DriverAvailiblityController@store')->name('store');
            Route::get('/{driverAvailiblity}/edit', 'DriverAvailiblityController@edit')->name('edit');
            Route::post('/bulk-destroy', 'DriverAvailiblityController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{driverAvailiblity}', 'DriverAvailiblityController@update')->name('update');
            Route::delete('/{driverAvailiblity}', 'DriverAvailiblityController@destroy')->name('destroy');
        });
    });
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('cities')->name('cities/')->group(static function () {
            Route::get('/', 'CityController@index')->name('index');
            Route::get('/create', 'CityController@create')->name('create');
            Route::post('/', 'CityController@store')->name('store');
            Route::get('/{city}/edit', 'CityController@edit')->name('edit');
            Route::post('/bulk-destroy', 'CityController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{city}', 'CityController@update')->name('update');
            Route::delete('/{city}', 'CityController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('city/{id}/city-pricings')->name('city-pricings/')->group(static function () {
            Route::get('/', 'CityPricingController@index')->name('index');
            Route::get('/create', 'CityPricingController@create')->name('create');
            Route::post('/', 'CityPricingController@store')->name('store');
            Route::get('/{cityPricing}/edit', 'CityPricingController@edit')->name('edit');
            Route::post('/bulk-destroy', 'CityPricingController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{cityPricing}', 'CityPricingController@update')->name('update');
            Route::delete('/{cityPricing}', 'CityPricingController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('assistant/{id}/assistant-availbilities')->name('assistant-availbilities/')->group(static function () {
            Route::get('/', 'AssistantAvailbilityController@index')->name('index');
            Route::get('/create', 'AssistantAvailbilityController@create')->name('create');
            Route::post('/', 'AssistantAvailbilityController@store')->name('store');
            Route::get('/{assistantAvailbility}/edit', 'AssistantAvailbilityController@edit')->name('edit');
            Route::post('/bulk-destroy', 'AssistantAvailbilityController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{assistantAvailbility}', 'AssistantAvailbilityController@update')->name('update');
            Route::delete('/{assistantAvailbility}', 'AssistantAvailbilityController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('job-locations')->name('job-locations/')->group(static function () {
            Route::get('/', 'JobLocationController@index')->name('index');
            Route::get('/create', 'JobLocationController@create')->name('create');
            Route::post('/', 'JobLocationController@store')->name('store');
            Route::get('/{jobLocation}/edit', 'JobLocationController@edit')->name('edit');
            Route::post('/bulk-destroy', 'JobLocationController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{jobLocation}', 'JobLocationController@update')->name('update');
            Route::delete('/{jobLocation}', 'JobLocationController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('driver-locations')->name('driver-locations/')->group(static function () {
            Route::get('/', 'DriverLocationController@index')->name('index');
            Route::get('/create', 'DriverLocationController@create')->name('create');
            Route::post('/', 'DriverLocationController@store')->name('store');
            Route::get('/{driverLocation}/edit', 'DriverLocationController@edit')->name('edit');
            Route::post('/bulk-destroy', 'DriverLocationController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{driverLocation}', 'DriverLocationController@update')->name('update');
            Route::delete('/{driverLocation}', 'DriverLocationController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('dashboard')->name('dashboards/')->group(static function () {
            Route::get('/', 'DashboardController@index')->name('index');
            Route::get('/create', 'DashboardController@create')->name('create');
            Route::post('/', 'DashboardController@store')->name('store');
            Route::get('/{dashboard}/edit', 'DashboardController@edit')->name('edit');
            Route::post('/bulk-destroy', 'DashboardController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{dashboard}', 'DashboardController@update')->name('update');
            Route::delete('/{dashboard}', 'DashboardController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('vendor-service-prices')->name('vendor-service-prices/')->group(static function () {
            Route::get('/', 'VendorServicePriceController@index')->name('index');
            Route::get('/create', 'VendorServicePriceController@create')->name('create');
            Route::post('/', 'VendorServicePriceController@store')->name('store');
            Route::get('/{vendorServicePrice}/edit', 'VendorServicePriceController@edit')->name('edit');
            Route::post('/bulk-destroy', 'VendorServicePriceController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{vendorServicePrice}', 'VendorServicePriceController@update')->name('update');
            Route::delete('/{vendorServicePrice}', 'VendorServicePriceController@destroy')->name('destroy');
        });
    });
});


// /* Auto-generated admin routes */
// Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
//     Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
//         Route::prefix('companies/add')->name('companies/')->group(static function () {
//             Route::get('/', 'CompaniesController@index')->name('index');
//             Route::get('/create', 'CompaniesController@create')->name('create');
//             Route::post('/', 'CompaniesController@store')->name('store');
//             Route::get('/{company}/edit', 'CompaniesController@edit')->name('edit');
//             Route::post('/bulk-destroy', 'CompaniesController@bulkDestroy')->name('bulk-destroy');
//             Route::post('/{company}', 'CompaniesController@update')->name('update');
//             Route::delete('/{company}', 'CompaniesController@destroy')->name('destroy');
//         });
//     });
// });


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('profiles')->name('profiles/')->group(static function () {
            Route::get('/', 'ProfilesController@index')->name('index');
            Route::get('/create', 'ProfilesController@create')->name('create');
            Route::post('/', 'ProfilesController@store')->name('store');
            Route::get('/{profile}/edit', 'ProfilesController@edit')->name('edit');
            Route::post('/bulk-destroy', 'ProfilesController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{profile}', 'ProfilesController@update')->name('update');
            Route::delete('/{profile}', 'ProfilesController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('profile-settings')->name('profile-settings/')->group(static function () {
            Route::get('/', 'ProfileSettingsController@index')->name('index');
            Route::get('/create', 'ProfileSettingsController@create')->name('create');
            Route::post('/', 'ProfileSettingsController@store')->name('store');
            // Route::get('/{profileSetting}/edit', 'ProfileSettingsController@edit')->name('edit');
            // Route::post('/bulk-destroy', 'ProfileSettingsController@bulkDestroy')->name('bulk-destroy');
            // Route::post('/{profileSetting}', 'ProfileSettingsController@update')->name('update');
            // Route::delete('/{profileSetting}', 'ProfileSettingsController@destroy')->name('destroy');
        });
    });
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('working-hours')->name('working-hours/')->group(static function () {
            Route::get('/', 'WorkingHoursController@index')->name('index');
            Route::get('/create', 'WorkingHoursController@create')->name('create');
            Route::post('/', 'WorkingHoursController@store')->name('store');
            Route::get('/{workingHour}/edit', 'WorkingHoursController@edit')->name('edit');
            Route::post('/bulk-destroy', 'WorkingHoursController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{workingHour}', 'WorkingHoursController@update')->name('update');
            Route::delete('/{workingHour}', 'WorkingHoursController@destroy')->name('destroy');
        });
    });
});

Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('daily-attendances')->name('daily-attendances/')->group(static function () {
            Route::get('/', 'DailyAttendanceController@index')->name('index');
            Route::get('/create', 'DailyAttendanceController@create')->name('create');
            Route::post('/', 'DailyAttendanceController@store')->name('store');
            Route::get('/{dailyAttendance}/edit', 'DailyAttendanceController@edit')->name('edit');
            Route::post('/bulk-destroy', 'DailyAttendanceController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{dailyAttendance}', 'DailyAttendanceController@update')->name('update');
            Route::delete('/{dailyAttendance}', 'DailyAttendanceController@destroy')->name('destroy');
            Route::get('/events', 'DailyAttendanceController@getEvents')->name('getEvents');
            Route::get('/details/{date}', 'DailyAttendanceController@getAttendance')->name('getAttendance');
            Route::get('/drivers', 'DailyAttendanceController@drivers')->name('drivers');
            // routes/web.php
            Route::get('/{driverId}/{date}', 'DailyAttendanceController@getDriverAttendace')->name('getDriverAttendance');
        });
    });
});
/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('drivers/{id}/punch-reports')->name('punch-reports/')->group(function () {
            Route::get('/', 'PunchReportController@index')->name('index');
            Route::get('/create', 'PunchReportController@create')->name('create');
            Route::post('/', 'PunchReportController@store')->name('store');
            Route::get('/{punchReport}/edit', 'PunchReportController@edit')->name('edit');
            Route::post('/bulk-destroy', 'PunchReportController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{punchReport}', 'PunchReportController@update')->name('update');
            Route::delete('/{punchReport}', 'PunchReportController@destroy')->name('destroy');
            Route::post('/{punchReport}/edit_report', 'PunchReportController@editReport')->name('editReport');
            Route::post('/{punchReport}/update_report', 'PunchReportController@updateReport')->name('updateReport');
        });
    });
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('inspection-forms')->name('inspection-forms/')->group(static function () {
            Route::get('/', 'InspectionFormController@index')->name('index');
            Route::get('/create', 'InspectionFormController@create')->name('create');
            Route::post('/', 'InspectionFormController@store')->name('store');
            Route::get('/{inspectionForm}/edit', 'InspectionFormController@edit')->name('edit');
            Route::post('/bulk-destroy', 'InspectionFormController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{inspectionForm}', 'InspectionFormController@update')->name('update');
            Route::delete('/{inspectionForm}', 'InspectionFormController@destroy')->name('destroy');
        });
    });
});


Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin.')->group(static function () {
        Route::prefix('location-settings')->name('location-settings.')->group(static function () {
            Route::get('/', 'LocationSettingsController@index')->name('index');
            Route::get('/create', 'LocationSettingsController@create')->name('create');
            Route::post('/', 'LocationSettingsController@store')->name('store');
            Route::get('/{locationSetting}/edit', 'LocationSettingsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'LocationSettingsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{locationSetting}', 'LocationSettingsController@update')->name('update');
            Route::delete('/{locationSetting}', 'LocationSettingsController@destroy')->name('destroy');
        });
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('geo-locations')->name('geo-locations/')->group(static function () {
            Route::get('/', 'GeoLocationsController@index')->name('index');
            Route::get('/create', 'GeoLocationsController@create')->name('create');
            Route::post('/', 'GeoLocationsController@store')->name('store');
            Route::get('/{geoLocation}/edit', 'GeoLocationsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'GeoLocationsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{geoLocation}', 'GeoLocationsController@update')->name('update');
            Route::delete('/{geoLocation}', 'GeoLocationsController@destroy')->name('destroy');
        });
    });
});
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('employee-approve')->name('drivers/')->group(static function () {
            Route::get('/', 'DriversController@EmployeeApprove')->name('employeeindex');
            Route::post('/drivers/{driver}/approve', 'DriversController@approve')->name('driver.approve');
            Route::post('/drivers/{driver}/reject', 'DriversController@reject')->name('driver.reject');
        });
    });
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('cancellation-policies/')->name('cancellation-policies/')->group(static function () {
            Route::get('/', 'CancellationPoliciesController@index')->name('index');
            Route::get('/create', 'CancellationPoliciesController@create')->name('create');
            Route::post('/', 'CancellationPoliciesController@store')->name('store');
            Route::get('/{cancellationPolicy}/edit', 'CancellationPoliciesController@edit')->name('edit');
            Route::post('/bulk-destroy', 'CancellationPoliciesController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{cancellationPolicy}', 'CancellationPoliciesController@update')->name('update');
            Route::delete('/{cancellationPolicy}', 'CancellationPoliciesController@destroy')->name('destroy');
        });
    });
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('vendor-set-pricings')->name('vendor-set-pricings/')->group(static function () {
            Route::get('/', 'VendorSetPricingController@index')->name('index');
            Route::get('/create', 'VendorSetPricingController@create')->name('create');
            Route::post('/', 'VendorSetPricingController@store')->name('store');
            Route::get('/{vendorSetPricing}/edit', 'VendorSetPricingController@edit')->name('edit');
            Route::post('/bulk-destroy', 'VendorSetPricingController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{vendorSetPricing}', 'VendorSetPricingController@update')->name('update');
            Route::delete('/{vendorSetPricing}', 'VendorSetPricingController@destroy')->name('destroy');
        });
    });
});

// Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {

//     Route::get('admin/reports', [ReportController::class, 'index'])->name('admin_reports');
//     Route::get('reports/export', [ReportController::class, 'export'])->name('reports_export');
// });

// Protected subscription routes
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(function () {
    Route::get('/subscription', [JobsController::class, 'generateJobs']);
    Route::get('/admin/jobs/toggle-subscription/{id}', [JobsController::class, 'toggleSubscription'])->name('admin.jobs.toggle-subscription');
});



/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('user-document-uploads')->name('user-document-uploads/')->group(static function () {
            Route::get('/', 'UserDocumentUploadController@index')->name('index');
            Route::get('/create', 'UserDocumentUploadController@create')->name('create');
            Route::post('/', 'UserDocumentUploadController@store')->name('store');
            Route::get('/{userDocumentUpload}/edit', 'UserDocumentUploadController@edit')->name('edit');
            Route::post('/bulk-destroy', 'UserDocumentUploadController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{userDocumentUpload}', 'UserDocumentUploadController@update')->name('update');
            Route::delete('/{userDocumentUpload}', 'UserDocumentUploadController@destroy')->name('destroy');
        });
    });
});

Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::get('/audit-logs', [AuditController::class, 'index'])->name('audit.logs');
    Route::get('/export-audit/csv', [AuditExportController::class, 'exportCSV'])->name('export.audit.csv');
    Route::get('/export-audit/pdf', [AuditExportController::class, 'exportPDF'])->name('export.audit.pdf');

    Route::get('/admin/reports', [NewReportsController::class, 'newReports'])->name('admin.new_reports');
    Route::get('/admin/new-reports/columns/{table}', [NewReportsController::class, 'getColumns'])->name('admin.new_reports.columns');
    Route::post('/admin/new-reports/search', [NewReportsController::class, 'searchData'])->name('admin.new_reports.search');
    Route::post('/admin/new-reports/export', [NewReportsController::class, 'export'])->name('admin.new_reports.export');
    Route::get('/admin/new-reports/all-columns/{table}', [NewReportsController::class, 'getAllColumns']);

    // Notification
    // use App\Http\Controllers\NotificationController;

    Route::get('/admin/notifications/form', [NotificationController::class, 'notificationForm']);
    Route::post('/notifications/send', [NotificationController::class, 'sendNotification'])->name('notifications.send');
    Route::get('/notifications/unread', [NotificationController::class, 'getUnreadNotifications'])->name('getUnreadNotifications');

    // Mark ALL as read (optional use)
    Route::post('/notifications/read-all', [NotificationController::class, 'markNotificationsRead'])->name('notifications.readAll');

    // ✅ Mark SINGLE notification as read
    Route::post('/notifications/read-single', [NotificationController::class, 'markSingleNotificationRead'])->name('notifications.markAsRead');
});

// Route::get('/admin/new-reports/export', [NewReportsController::class, 'export'])->name('new_reports_export');


Route::get('/api/app-settings', function () {
    $settings = ProfileSetting::first();

    if (!$settings) {
        return response()->json(['message' => 'No settings found'], 404);
    }

    return response()->json($settings);
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('vehicles/{id}/vehicle-proof')->name('vehicle-proof/')->group(function () {
            Route::get('/', 'VehicleProofController@index')->name('index');
            Route::get('/create', 'VehicleProofController@create')->name('create');
            Route::post('/', 'VehicleProofController@store')->name('store');
            Route::get('/{vehicleProof}/edit', 'VehicleProofController@edit')->name('edit');
            Route::post('/bulk-destroy', 'VehicleProofController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{vehicleProof}', 'VehicleProofController@update')->name('update');
            Route::delete('/{vehicleProof}', 'VehicleProofController@destroy')->name('destroy');
        });
    });
});

Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {

    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('settings')->name('settings/')->group(static function () {
            Route::get('/', 'SettingController@index')->name('index');
            Route::post('/', 'SettingController@store')->name('store');
            Route::get('/get_commission', 'SettingController@getCommission')->name('getCommission');
        });
    });
});


Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
    Route::prefix('vehicle/{id}/vehicle-proof')->name('vehicle-proof/')->group(static function () {
        Route::get('/', 'VehicleProofController@index')->name('index');
        Route::get('/create', 'VehicleProofController@create')->name('create');
        Route::post('/', 'VehicleProofController@store')->name('store');
        Route::get('/{vehicleProof}/edit', 'VehicleProofController@edit')->name('edit');
        Route::post('/bulk-destroy', 'VehicleProofController@bulkDestroy')->name('bulk-destroy');
        Route::post('/{vehicleProof}', 'VehicleProofController@update')->name('update');
        Route::delete('/{vehicleProof}', 'VehicleProofController@destroy')->name('destroy');
    });
});

/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('overall-pricings')->name('overall-pricings/')->group(static function () {
            Route::get('/', 'OverallPricingController@index')->name('index');
            Route::get('/create',                                       'OverallPricingController@create')->name('create');
            Route::post('/',                                            'OverallPricingController@store')->name('store');
            Route::get('/{overallPricing}/edit',                        'OverallPricingController@edit')->name('edit');
            Route::post('/bulk-destroy',                                'OverallPricingController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{overallPricing}',                            'OverallPricingController@update')->name('update');
            Route::delete('/{overallPricing}',                          'OverallPricingController@destroy')->name('destroy');
        });
    });

    Route::get('/notifications', [NewNotificationSettingController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/create', [NewNotificationSettingController::class, 'create'])->name('notifications.create');
    Route::post('/notifications', [NewNotificationSettingController::class, 'store'])->name('notifications.store');
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('new-drivers')->name('new-drivers/')->group(static function () {
            Route::get('/', 'NewDriversController@index')->name('index');
            Route::get('/create', 'NewDriversController@create')->name('create');
            Route::post('/', 'NewDriversController@store')->name('store');
            Route::get('/{newDriver}/edit', 'NewDriversController@edit')->name('edit');
            Route::post('/bulk-destroy', 'NewDriversController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{newDriver}', 'NewDriversController@update')->name('update');
            Route::delete('/{newDriver}', 'NewDriversController@destroy')->name('destroy');
        });
    });
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('drivers')->name('drivers/')->group(static function () {
            Route::get('/', 'DriversController@index')->name('index');
            Route::get('/create', 'DriversController@create')->name('create');
            Route::post('/', 'DriversController@store')->name('store');
            Route::get('/{driver}/edit', 'DriversController@edit')->name('edit');
            Route::post('/bulk-destroy', 'DriversController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{driver}', 'DriversController@update')->name('update');
            Route::delete('/{driver}', 'DriversController@destroy')->name('destroy');
        });
    });
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('vehicle-locations')->name('vehicle-locations/')->group(static function () {
            Route::get('/',                                             'VehicleLocationsController@index')->name('index');
            Route::get('/create',                                       'VehicleLocationsController@create')->name('create');
            Route::post('/',                                            'VehicleLocationsController@store')->name('store');
            Route::get('/{vehicleLocation}/edit',                       'VehicleLocationsController@edit')->name('edit');
            Route::post('/bulk-destroy',                                'VehicleLocationsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{vehicleLocation}',                           'VehicleLocationsController@update')->name('update');
            Route::delete('/{vehicleLocation}',                         'VehicleLocationsController@destroy')->name('destroy');
        });
    });
});


// Protected maintenance and admin routes
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(function () {
    Route::get('/truncateTables', [App\Http\Controllers\MaintenanceController::class, 'truncateTables']);
    Route::post('/admin/customers/togglestatusupdate/{customer}', [CustomersController::class, 'togglestatusupdate']);
    Route::get('admin/pages/{page}/view', [App\Http\Controllers\Admin\PagesController::class, 'view'])->name('view');
});


/* Auto-generated admin routes */
Route::middleware(['auth:' . config('admin-auth.defaults.guard'), 'admin'])->group(static function () {
    Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->name('admin/')->group(static function () {
        Route::prefix('pluggable-jobs')->name('pluggable-jobs/')->group(static function () {
            Route::get('/', 'PluggableJobsController@index')->name('index');
            Route::get('/create', 'PluggableJobsController@create')->name('create');
            Route::post('/', 'PluggableJobsController@store')->name('store');
            Route::get('/{pluggableJob}/edit', 'PluggableJobsController@edit')->name('edit');
            Route::post('/bulk-destroy', 'PluggableJobsController@bulkDestroy')->name('bulk-destroy');
            Route::post('/{pluggableJob}', 'PluggableJobsController@update')->name('update');
            Route::delete('/{pluggableJob}', 'PluggableJobsController@destroy')->name('destroy');
            Route::get('/{id}/qr-pdf', 'PluggableJobsController@downloadQrPdf')->name('admin.pluggable-jobs.qr-pdf');
        });
    });
});
