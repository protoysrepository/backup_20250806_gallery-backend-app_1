<?php
// ZzZ
// routes\api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\CustomerController;

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PersonController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\QueueController;

use App\Http\Controllers\Api\CheckDataController;
use App\Http\Controllers\Api\SearchDataController;

use App\Http\Controllers\Api\CreateDataController;
use App\Http\Controllers\Api\ReadDataController;
use App\Http\Controllers\Api\UpdateDataController;
use App\Http\Controllers\Api\DeleteDataController;

use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\Api\DownloadController;

use App\Http\Controllers\Api\AddressThailandController;
use App\Http\Controllers\Api\MailController;

use App\Http\Controllers\Api\MetaController;
use App\Http\Controllers\Api\AnalyticsController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ##########################################PUBLIC_ROUTE.START##########################################
// users
Route::post('register', [UserAuthController::class, 'register']);
Route::post('login', [UserAuthController::class, 'login']);

// address-thailand
Route::prefix('role/user/utils/address-thailand')->group(function () {
    Route::get('/provinces', [AddressThailandController::class, 'getProvinces']);
    Route::get('/amphoes', [AddressThailandController::class, 'getAmphoes']);
    Route::get('/tambons', [AddressThailandController::class, 'getTambons']);
    Route::get('/zipcode', [AddressThailandController::class, 'getZipcode']);
});

// mail
Route::prefix('role/user/mails')->group(function () {
    Route::post('/gmail/send', [MailController::class, 'sendTestMail']); 
});

// meta
Route::prefix('role/user/meta')->group(function () {
    Route::post('/post-image', [MetaController::class, 'postImageToPage']);
});

// analytics
Route::prefix('role/user/analytics')->group(function () {
    Route::get('google/analytics/realtime', [AnalyticsController::class, 'realtime']);
    Route::get('google/analytics/daily', [AnalyticsController::class, 'daily']);
});

// Check Data
Route::prefix('role/user/check-data')->group(function () {
    Route::get('/check-product-by-status/{status}', [CheckDataController::class, 'checkProductByStatus']);
    Route::get('/check-person-by-status/{status}', [CheckDataController::class, 'checkPersonByStatus']);
});

// Search Data
Route::prefix('role/user/search-data')->group(function () {
    Route::post('/search-product-by-name', [SearchDataController::class, 'searchProductByName']);
    Route::post('/search-person-by-name', [SearchDataController::class, 'searchPersonByName']);
    Route::post('/search-person-by-phone', [SearchDataController::class, 'searchPersonByPhone']);
    Route::post('/search-oldest-pending-queue', [SearchDataController::class, 'searchOldestPendingQueue']);
    Route::get('/search-queue-by-id/{id}', [SearchDataController::class, 'searchQueueById']);
    Route::post('/search-queue-by-event-and-qrcode', [SearchDataController::class, 'searchQueueByEventCodeAndQrcode']);
});

// Create Data
Route::prefix('role/user/create-data')->group(function () {
    Route::post('/create-product', [CreateDataController::class, 'createProduct']);
    Route::post('/create-person', [CreateDataController::class, 'createPerson']);
    Route::post('/create-queue', [CreateDataController::class, 'createQueue']);
});

// Read Data
Route::prefix('role/user/read-data')->group(function () {
    Route::get('/read-product-by-status/{status}', [ReadDataController::class, 'getProductByStatus']);
    Route::get('/read-person-by-status/{status}', [ReadDataController::class, 'getPersonByStatus']);

    Route::get('/read-gallery-by-event/{event_code}', [ReadDataController::class, 'getGalleryByEventCode']);
    Route::get('/read-gallery-by-event-and-qrcode/{event_code}/{qrcode}', [ReadDataController::class, 'getGalleryByEventCodeAndQrcode']);
});

// Update Data
Route::prefix('role/user/update-data')->group(function () {
    Route::put('/update-product-status-by-id/{id}', [UpdateDataController::class, 'updateProductStatusById']);
    Route::put('/update-person-status-by-id/{id}', [UpdateDataController::class, 'updatePersonStatusById']);
    Route::put('/update-person-full-by-id/{id}', [UpdateDataController::class, 'updatePersonFullById']);
    Route::put('/update-person-participated-status-by-id/{id}', [UpdateDataController::class, 'updatePersonParticipatedStatusById']);
    Route::put('/update-queue-queue-status-by-id/{id}', [UpdateDataController::class, 'updateQueueQueueStatusById']);
    Route::put('/update-queue-queue-status-by-event-qrcode', [UpdateDataController::class, 'updateQueueQueueStatusByEventQrcode']);
});

// Delete Data
Route::prefix('role/user/delete-data')->group(function () {
    Route::delete('/delete-product-by-id/{id}', [DeleteDataController::class, 'deleteProductById']);
    Route::delete('/delete-person-by-id/{id}', [DeleteDataController::class, 'deletePersonById']);
});

// Upload
Route::prefix('role/user/upload')->group(function () {
    Route::post('/upload-gallery', [UploadController::class, 'uploadGallery']);
});

Route::prefix('role/user/download')->group(function () {
    Route::get('/download-by-event/{event_code}', [DownloadController::class, 'downloadByEventCode']);
    Route::get('/download-by-qrcode/{event_code}/{qrcode}', [DownloadController::class, 'downloadByQrCode']);
});

// CRUD: products
Route::prefix('role/user/products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::post('/', [ProductController::class, 'store']);
    Route::get('/{id}', [ProductController::class, 'show']);
    Route::put('/{id}', [ProductController::class, 'update']);
    Route::delete('/{id}', [ProductController::class, 'destroy']);
});

// CRUD: persons
Route::prefix('role/user/persons')->group(function () {
    Route::get('/', [PersonController::class, 'index']);
    Route::post('/', [PersonController::class, 'store']);
    Route::get('/{id}', [PersonController::class, 'show']);
    Route::put('/{id}', [PersonController::class, 'update']);
    Route::delete('/{id}', [PersonController::class, 'destroy']);
});

// CRUD: gallery
Route::prefix('role/user/gallery')->group(function () {
    Route::get('/', [GalleryController::class, 'index']);
    Route::post('/', [GalleryController::class, 'store']);
    Route::get('/{id}', [GalleryController::class, 'show']);
    Route::put('/{id}', [GalleryController::class, 'update']);
    Route::delete('/{id}', [GalleryController::class, 'destroy']);
});

// CRUD: queues
Route::prefix('role/user/queues')->group(function () {
    Route::get('/', [QueueController::class, 'index']);
    Route::post('/', [QueueController::class, 'store']);
    Route::get('/{id}', [QueueController::class, 'show']);
    Route::put('/{id}', [QueueController::class, 'update']);
    Route::delete('/{id}', [QueueController::class, 'destroy']);
});
// ##########################################PUBLIC_ROUTE.END##########################################

// ##########################################PRIVATE_ROUTE.START##########################################
// Authenticated routes
Route::middleware(['auth:sanctum', 'token.expiration'])->group(function () {
    Route::post('role/admin/logout', [UserAuthController::class, 'logout']);
    Route::get('role/admin/user', function (Request $request) {
        return $request->user();
    });

    // Check Data
    Route::prefix('role/admin/check-data')->group(function () {
        Route::get('/check-product-by-status/{status}', [CheckDataController::class, 'checkProductByStatus']);
        Route::get('/check-person-by-status/{status}', [CheckDataController::class, 'checkPersonByStatus']);
    });

    // Search Data
    Route::prefix('role/admin/search-data')->group(function () {
        Route::get('/search-product-by-name/{name}', [SearchDataController::class, 'searchProductByName']);
        Route::get('/search-person-by-name/{name}', [SearchDataController::class, 'searchPersonByName']);
    });

    // Create Data
    Route::prefix('role/admin/create-data')->group(function () {
        Route::post('/create-product', [CreateDataController::class, 'createProduct']);
        Route::post('/create-person', [CreateDataController::class, 'createPerson']);
    });

    // Read Data
    Route::prefix('role/admin/read-data')->group(function () {
        Route::get('/read-product-by-status/{status}', [ReadDataController::class, 'getProductByStatus']);
        Route::get('/read-person-by-status/{status}', [ReadDataController::class, 'getPersonByStatus']);
    });

    // Update Data
    Route::prefix('role/admin/update-data')->group(function () {
        Route::put('/update-product-status-by-id/{id}', [UpdateDataController::class, 'updateProductStatusById']);
        Route::put('/update-person-status-by-id/{id}', [UpdateDataController::class, 'updatePersonStatusById']);
    });

    // Delete Data
    Route::prefix('role/admin/delete-data')->group(function () {
        Route::delete('/delete-product-by-id/{id}', [DeleteDataController::class, 'deleteProductById']);
        Route::delete('/delete-person-by-id/{id}', [DeleteDataController::class, 'deletePersonById']);
    });

    // CRUD: products
    Route::prefix('role/admin/products')->group(function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::post('/', [ProductController::class, 'store']);
        Route::get('/{id}', [ProductController::class, 'show']);
        Route::put('/{id}', [ProductController::class, 'update']);
        Route::delete('/{id}', [ProductController::class, 'destroy']);
    });

    // CRUD: persons
    Route::prefix('role/admin/persons')->group(function () {
        Route::get('/', [PersonController::class, 'index']);
        Route::post('/', [PersonController::class, 'store']);
        Route::get('/{id}', [PersonController::class, 'show']);
        Route::put('/{id}', [PersonController::class, 'update']);
        Route::delete('/{id}', [PersonController::class, 'destroy']);
    });

    // CRUD: gallery
    Route::prefix('role/admin/gallery')->group(function () {
        Route::get('/', [GalleryController::class, 'index']);
        Route::post('/', [GalleryController::class, 'store']);
        Route::get('/{id}', [GalleryController::class, 'show']);
        Route::put('/{id}', [GalleryController::class, 'update']);
        Route::delete('/{id}', [GalleryController::class, 'destroy']);
    });
    
    // CRUD: queues
    Route::prefix('role/admin/queues')->group(function () {
        Route::get('/', [QueueController::class, 'index']);
        Route::post('/', [QueueController::class, 'store']);
        Route::get('/{id}', [QueueController::class, 'show']);
        Route::put('/{id}', [QueueController::class, 'update']);
        Route::delete('/{id}', [QueueController::class, 'destroy']);
    });

    Route::middleware(['role_status:0'])->group(function () {
        Route::post('role/admin/action', [AdminController::class, 'action']);
    });

    Route::middleware(['role_status:1'])->group(function () {
        Route::post('role/staff/action', [StaffController::class, 'action']);
    });

    Route::middleware(['role_status:2'])->group(function () {
        Route::post('role/customer/action', [CustomerController::class, 'action']);
    });
});
// ##########################################PRIVATE_ROUTE.START##########################################