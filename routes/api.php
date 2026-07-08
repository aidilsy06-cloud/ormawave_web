<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentFeatureController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Event & Announcement API endpoints
    Route::get('/events', [\App\Http\Controllers\Api\EventApiController::class, 'index']);
    Route::post('/events', [\App\Http\Controllers\Api\EventApiController::class, 'store']);
    Route::post('/events/{event}/presence-code', [\App\Http\Controllers\Api\EventApiController::class, 'updatePresenceCode']);
    Route::post('/events/{event}/presence', [\App\Http\Controllers\Api\EventApiController::class, 'submitPresence']);
    Route::get('/events/{event}/presences', [\App\Http\Controllers\Api\EventApiController::class, 'getPresenceReport']);
    Route::post('/events/{event}/lpj', [\App\Http\Controllers\Api\EventApiController::class, 'uploadLpj']);

    Route::get('/announcements', [\App\Http\Controllers\Api\EventApiController::class, 'announcements']);
    Route::post('/announcements', [\App\Http\Controllers\Api\EventApiController::class, 'storeAnnouncement']);

    // Student Dashboard Features
    Route::get('/elections', [StudentFeatureController::class, 'elections']);
    Route::get('/elections/{election}', [StudentFeatureController::class, 'election']);
    Route::post('/elections/{election}/vote', [StudentFeatureController::class, 'castVote']);

    Route::get('/documents', [StudentFeatureController::class, 'documents']);
    Route::post('/documents', [StudentFeatureController::class, 'storeDocument']);

    Route::get('/points', [StudentFeatureController::class, 'points']);
    Route::post('/points', [StudentFeatureController::class, 'storePoint']);

    Route::get('/my-organizations', [StudentFeatureController::class, 'myOrganizations']);
    Route::get('/applications', [StudentFeatureController::class, 'applications']);

    // Ormawa Listing & Details
    Route::get('/ormawas', [StudentFeatureController::class, 'ormawas']);
    Route::get('/ormawas/{ormawa}', [StudentFeatureController::class, 'ormawaDetail']);
    Route::post('/ormawas/{ormawa}/register', [StudentFeatureController::class, 'registerOrmawa']);
    Route::get('/ormawas/{ormawa}/finance', [StudentFeatureController::class, 'ormawaFinance']);

    // MPM / Super Admin Audit Features
    Route::get('/mpm/lpj', [\App\Http\Controllers\Api\MpmFeatureController::class, 'getLpjEvents']);
    Route::post('/mpm/lpj/{event}/process', [\App\Http\Controllers\Api\MpmFeatureController::class, 'processLpj']);
    Route::get('/mpm/documents', [\App\Http\Controllers\Api\MpmFeatureController::class, 'getDocumentRequests']);
    Route::post('/mpm/documents/{documentRequest}/process', [\App\Http\Controllers\Api\MpmFeatureController::class, 'processDocumentRequest']);
    Route::get('/mpm/points', [\App\Http\Controllers\Api\MpmFeatureController::class, 'getPointClaims']);
    Route::post('/mpm/points/{activityPoint}/process', [\App\Http\Controllers\Api\MpmFeatureController::class, 'processPointClaim']);
    Route::get('/mpm/broadcasts', [\App\Http\Controllers\Api\MpmFeatureController::class, 'getBroadcasts']);
    Route::post('/mpm/broadcasts', [\App\Http\Controllers\Api\MpmFeatureController::class, 'sendBroadcast']);
    Route::post('/mpm/broadcasts/delete', [\App\Http\Controllers\Api\MpmFeatureController::class, 'deleteBroadcast']);

    // Super Admin Ormawa CRUD
    Route::get('/mpm/ormawas', [\App\Http\Controllers\Api\MpmFeatureController::class, 'getOrmawas']);
    Route::post('/mpm/ormawas', [\App\Http\Controllers\Api\MpmFeatureController::class, 'storeOrmawa']);
    Route::post('/mpm/ormawas/{ormawa}/update', [\App\Http\Controllers\Api\MpmFeatureController::class, 'updateOrmawa']);
    Route::delete('/mpm/ormawas/{ormawa}', [\App\Http\Controllers\Api\MpmFeatureController::class, 'deleteOrmawa']);

    // Super Admin User CRUD
    Route::get('/mpm/users', [\App\Http\Controllers\Api\MpmFeatureController::class, 'getUsers']);
    Route::post('/mpm/users', [\App\Http\Controllers\Api\MpmFeatureController::class, 'storeUser']);
    Route::post('/mpm/users/{user}/update', [\App\Http\Controllers\Api\MpmFeatureController::class, 'updateUser']);
    Route::delete('/mpm/users/{user}', [\App\Http\Controllers\Api\MpmFeatureController::class, 'deleteUser']);

    // Ormawa Admin Features
    Route::get('/admin/members', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'getMembers']);
    Route::post('/admin/members', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'storeMember']);
    Route::post('/admin/members/{member}/update', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'updateMember']);
    Route::delete('/admin/members/{member}', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'destroyMember']);
    Route::get('/admin/recruitment', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'getRecruitmentData']);
    Route::post('/admin/recruitment/settings', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'updateRecruitmentSettings']);
    Route::post('/admin/recruitment/{application}/process', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'processApplication']);

    // Ormawa Admin Finance Features
    Route::get('/admin/finance', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'getTransactions']);
    Route::post('/admin/finance', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'storeTransaction']);
    Route::post('/admin/finance/{transaction}/update', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'updateTransaction']);
    Route::delete('/admin/finance/{transaction}', [\App\Http\Controllers\Api\OrmawaAdminFeatureController::class, 'destroyTransaction']);
});
