<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicOrmawaController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\PublicDocumentationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\OrmawaAdminController;
use App\Http\Controllers\Dashboard\StudentController;
use App\Http\Controllers\Dashboard\MpmController;

// Public Portal Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Ormawa Public Routes
Route::get('/ormawa', [PublicOrmawaController::class, 'index'])->name('ormawa.index');
Route::get('/ormawa/{slug}', [PublicOrmawaController::class, 'show'])->name('ormawa.show');
Route::post('/ormawa/{slug}/apply', [PublicOrmawaController::class, 'apply'])->name('ormawa.apply')->middleware('auth');

// Event Public Routes
Route::get('/events', [PublicEventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [PublicEventController::class, 'show'])->name('events.show');
Route::post('/events/{slug}/register', [PublicEventController::class, 'register'])->name('events.register');
Route::post('/events/{slug}/cancel', [PublicEventController::class, 'cancel'])->name('events.cancel');

// Gallery/Documentation Public Routes
Route::get('/documentations', [PublicDocumentationController::class, 'index'])->name('documentations.index');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // WhatsApp OTP Registration Routes
    Route::get('/register/otp', [RegisterController::class, 'showOtpForm'])->name('register.otp');
    Route::post('/register/otp', [RegisterController::class, 'verifyOtp']);
    Route::post('/register/otp/resend', [RegisterController::class, 'resendOtp'])->name('register.otp.resend');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Auth Dashboard Redirector
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Dashboard Routes Group (Requires Auth)
Route::middleware('auth')->prefix('dashboard')->group(function () {
    
    // Super Admin Routes
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('dashboard.admin');
        Route::get('/admin/ormawas', [AdminController::class, 'ormawas'])->name('admin.ormawas');
        Route::post('/admin/ormawas', [AdminController::class, 'storeOrmawa'])->name('admin.ormawas.store');
        Route::put('/admin/ormawas/{ormawa}', [AdminController::class, 'updateOrmawa'])->name('admin.ormawas.update');
        Route::delete('/admin/ormawas/{ormawa}', [AdminController::class, 'destroyOrmawa'])->name('admin.ormawas.destroy');
        
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::put('/admin/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.update_role');

        // Broadcasts
        Route::get('/admin/broadcasts', [AdminController::class, 'broadcastsIndex'])->name('admin.broadcasts.index');
        Route::post('/admin/broadcasts', [AdminController::class, 'sendBroadcast'])->name('admin.broadcasts.store');
        Route::delete('/admin/broadcasts', [AdminController::class, 'deleteBroadcast'])->name('admin.broadcasts.destroy');

        // Activity Points Audit
        Route::get('/admin/points', [AdminController::class, 'pointsIndex'])->name('admin.points.index');
        Route::post('/admin/points/{activityPoint}/process', [AdminController::class, 'processPointClaim'])->name('admin.points.process');
    });

    // Ormawa Admin Routes
    Route::middleware('role:ormawa_admin')->group(function () {
        Route::get('/ormawa', [OrmawaAdminController::class, 'index'])->name('dashboard.ormawa');
        Route::get('/ormawa/dashboard', [OrmawaAdminController::class, 'index'])->name('ormawa.dashboard'); // alias
        Route::put('/ormawa/profile', [OrmawaAdminController::class, 'updateProfile'])->name('ormawa.profile.update');
        
        Route::get('/ormawa/members', [OrmawaAdminController::class, 'members'])->name('ormawa.members');
        Route::post('/ormawa/members', [OrmawaAdminController::class, 'storeMember'])->name('ormawa.members.store');
        Route::put('/ormawa/members/{member}', [OrmawaAdminController::class, 'updateMember'])->name('ormawa.members.update');
        Route::delete('/ormawa/members/{member}', [OrmawaAdminController::class, 'destroyMember'])->name('ormawa.members.destroy');
        
        Route::get('/ormawa/events', [OrmawaAdminController::class, 'events'])->name('ormawa.events');
        Route::post('/ormawa/events', [OrmawaAdminController::class, 'storeEvent'])->name('ormawa.events.store');
        Route::put('/ormawa/events/{event}', [OrmawaAdminController::class, 'updateEvent'])->name('ormawa.events.update');
        Route::delete('/ormawa/events/{event}', [OrmawaAdminController::class, 'destroyEvent'])->name('ormawa.events.destroy');
        
        Route::get('/ormawa/documentations', [OrmawaAdminController::class, 'documentations'])->name('ormawa.documentations');
        Route::post('/ormawa/documentations', [OrmawaAdminController::class, 'storeDocumentation'])->name('ormawa.documentations.store');
        Route::delete('/ormawa/documentations/{documentation}', [OrmawaAdminController::class, 'destroyDocumentation'])->name('ormawa.documentations.destroy');
        
        Route::get('/ormawa/lpj', [OrmawaAdminController::class, 'lpjIndex'])->name('ormawa.lpj');
        Route::post('/ormawa/events/{event}/lpj', [OrmawaAdminController::class, 'uploadLpj'])->name('ormawa.events.upload_lpj');

        // Recruitment Management
        Route::get('/ormawa/recruitment', [OrmawaAdminController::class, 'recruitmentIndex'])->name('ormawa.recruitment');
        Route::post('/ormawa/recruitment/settings', [OrmawaAdminController::class, 'updateRecruitmentSettings'])->name('ormawa.recruitment.settings');
        Route::post('/ormawa/recruitment/{application}/accept', [OrmawaAdminController::class, 'acceptApplication'])->name('ormawa.recruitment.accept');
        Route::post('/ormawa/recruitment/{application}/reject', [OrmawaAdminController::class, 'rejectApplication'])->name('ormawa.recruitment.reject');

        // Event Presence & Participants Management
        Route::get('/ormawa/events/{event}/presence', [OrmawaAdminController::class, 'presenceIndex'])->name('ormawa.events.presence');
        Route::post('/ormawa/events/{event}/presence-code', [OrmawaAdminController::class, 'updatePresenceCode'])->name('ormawa.events.presence.update');
        Route::get('/ormawa/events/{event}/participants', [OrmawaAdminController::class, 'eventParticipants'])->name('ormawa.events.participants');
        Route::post('/ormawa/events/{event}/participants/{registration}/toggle-attendance', [OrmawaAdminController::class, 'toggleParticipantAttendance'])->name('ormawa.events.participants.toggle');

        // E-Voting / Election Management
        Route::get('/ormawa/elections', [OrmawaAdminController::class, 'electionsIndex'])->name('ormawa.elections.index');
        Route::post('/ormawa/elections', [OrmawaAdminController::class, 'storeElection'])->name('ormawa.elections.store');
        Route::put('/ormawa/elections/{election}', [OrmawaAdminController::class, 'updateElection'])->name('ormawa.elections.update');
        Route::delete('/ormawa/elections/{election}', [OrmawaAdminController::class, 'destroyElection'])->name('ormawa.elections.destroy');
        Route::get('/ormawa/elections/{election}/candidates', [OrmawaAdminController::class, 'candidatesIndex'])->name('ormawa.elections.candidates');
        Route::post('/ormawa/elections/{election}/candidates', [OrmawaAdminController::class, 'storeCandidate'])->name('ormawa.elections.candidates.store');
        Route::put('/ormawa/elections/{election}/candidates/{candidate}', [OrmawaAdminController::class, 'updateCandidate'])->name('ormawa.elections.candidates.update');
        Route::delete('/ormawa/elections/{election}/candidates/{candidate}', [OrmawaAdminController::class, 'destroyCandidate'])->name('ormawa.elections.candidates.destroy');
        Route::get('/ormawa/elections/{election}/results', [OrmawaAdminController::class, 'electionResults'])->name('ormawa.elections.results');

        // Financial / Cash Flow Transparency Management
        Route::get('/ormawa/finance', [OrmawaAdminController::class, 'financeIndex'])->name('ormawa.finance.index');
        Route::post('/ormawa/finance', [OrmawaAdminController::class, 'storeTransaction'])->name('ormawa.finance.store');
        Route::put('/ormawa/finance/{transaction}', [OrmawaAdminController::class, 'updateTransaction'])->name('ormawa.finance.update');
        Route::delete('/ormawa/finance/{transaction}', [OrmawaAdminController::class, 'destroyTransaction'])->name('ormawa.finance.destroy');

        // E-Surat / Document Request Management
        Route::get('/ormawa/documents', [OrmawaAdminController::class, 'documentsIndex'])->name('ormawa.documents.index');
        Route::post('/ormawa/documents', [OrmawaAdminController::class, 'storeDocumentRequest'])->name('ormawa.documents.store');
        Route::post('/ormawa/documents/{documentRequest}/process', [OrmawaAdminController::class, 'processDocumentRequest'])->name('ormawa.documents.process');

        // Broadcasts
        Route::get('/ormawa/broadcasts', [OrmawaAdminController::class, 'broadcastsIndex'])->name('ormawa.broadcasts.index');
        Route::post('/ormawa/broadcasts', [OrmawaAdminController::class, 'sendBroadcast'])->name('ormawa.broadcasts.store');
        Route::delete('/ormawa/broadcasts', [OrmawaAdminController::class, 'deleteBroadcast'])->name('ormawa.broadcasts.destroy');
    });

    // Student Routes
    Route::middleware('role:student')->group(function () {
        Route::get('/student', [StudentController::class, 'index'])->name('dashboard.student');
        Route::get('/student/profile', [StudentController::class, 'profile'])->name('student.profile');
        Route::put('/student/profile', [StudentController::class, 'updateProfile'])->name('student.profile.update');
        
        // Recruitment Applications & Notifications
        Route::get('/student/applications', [StudentController::class, 'applications'])->name('student.applications');
        Route::get('/student/my-organizations', [StudentController::class, 'myOrganizations'])->name('student.my_organizations');
        Route::post('/student/notifications/{notification}/read', [StudentController::class, 'readNotification'])->name('student.notifications.read');
        Route::post('/student/notifications/read-all', [StudentController::class, 'readAllNotifications'])->name('student.notifications.read_all');

        // Event Presence & Certificates
        Route::post('/student/events/{event}/presence', [StudentController::class, 'submitPresence'])->name('student.events.presence');
        Route::get('/student/certificates/{registration}', [StudentController::class, 'viewCertificate'])->name('student.certificates.show');

        // Student E-Voting / Pemilu
        Route::get('/student/elections', [StudentController::class, 'electionsIndex'])->name('student.elections');
        Route::get('/student/elections/{election}', [StudentController::class, 'electionShow'])->name('student.elections.show');
        Route::post('/student/elections/{election}/vote', [StudentController::class, 'castVote'])->name('student.elections.vote');

        // Student E-Surat
        Route::get('/student/documents', [StudentController::class, 'documentsIndex'])->name('student.documents.index');
        Route::post('/student/documents', [StudentController::class, 'storeDocumentRequest'])->name('student.documents.store');

        // Student Activity Points
        Route::get('/student/points', [StudentController::class, 'pointsIndex'])->name('student.points.index');
        Route::post('/student/points', [StudentController::class, 'storePointClaim'])->name('student.points.store');
    });

    // MPM Routes
    Route::middleware('role:mpm')->group(function () {
        Route::get('/mpm', [MpmController::class, 'index'])->name('dashboard.mpm');
        Route::post('/mpm/lpj/{event}/approve', [MpmController::class, 'approveLpj'])->name('mpm.lpj.approve');
        Route::post('/mpm/lpj/{event}/reject', [MpmController::class, 'rejectLpj'])->name('mpm.lpj.reject');

        // E-Surat Audit
        Route::get('/mpm/documents', [MpmController::class, 'documentsIndex'])->name('mpm.documents.index');
        Route::post('/mpm/documents/{documentRequest}/process', [MpmController::class, 'processDocumentRequest'])->name('mpm.documents.process');

        // Broadcasts
        Route::get('/mpm/broadcasts', [MpmController::class, 'broadcastsIndex'])->name('mpm.broadcasts.index');
        Route::post('/mpm/broadcasts', [MpmController::class, 'sendBroadcast'])->name('mpm.broadcasts.store');
        Route::delete('/mpm/broadcasts', [MpmController::class, 'deleteBroadcast'])->name('mpm.broadcasts.destroy');

        // Activity Points Audit
        Route::get('/mpm/points', [MpmController::class, 'pointsIndex'])->name('mpm.points.index');
        Route::post('/mpm/points/{activityPoint}/process', [MpmController::class, 'processPointClaim'])->name('mpm.points.process');
    });

    // Shared E-Surat Print Route
    Route::get('/dashboard/documents/{documentRequest}/print', [DashboardController::class, 'printDocument'])->name('documents.print');
});
