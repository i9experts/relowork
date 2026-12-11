    <?php

    use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AidProgramController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\FinancialManagementController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\AdminBillingController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SurveysController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\VolunteerSettingsController;
use App\Models\Organization;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    // Agar koi organization hi nahi bani hui to pehle organization setup form dikhayein
    if (Organization::count() === 0) {
        return redirect()->route('organization.register');
    }

    // Agar user logged in hai to unke role ke mutabiq redirect karein
    if (auth()->check()) {
        $u = auth()->user();
        if ($u && ($u->is_admin || (method_exists($u, 'isSystemAdmin') && $u->isSystemAdmin()))) {
            return redirect()->route('cms.admin.dashboard');
        }

        return redirect()->route('cms.dashboard.index');
    }

    // Organization address (org subdomain or ?subdomain=) -> straight to that org's login
    $host = request()->getHost();
    if (app()->environment('local')) {
        $onTenantHost = str_ends_with($host, '.localhost');
    } else {
        $baseHost = parse_url(config('app.url'), PHP_URL_HOST) ?: 'api.reliowork.com';
        $onTenantHost = str_ends_with($host, '.'.$baseHost);
    }
    if ($onTenantHost || request()->filled('subdomain')) {
        return redirect()->route('login', request()->only('subdomain'));
    }

    // Base address -> public landing page
    return view('landing');
})->name('root');

// Public organization registration (pehla step) - bina login ke accessible
Route::get('/organization/register', [OrganizationController::class, 'index'])->name('organization.register');
Route::post('/organization/register', [OrganizationController::class, 'store'])->name('organization.register.store');

// Organization email OTP verification routes
Route::get('/organization/{organization}/otp', [\App\Http\Controllers\OrganizationOtpController::class, 'show'])->name('organization.otp.show');
Route::post('/organization/{organization}/otp', [\App\Http\Controllers\OrganizationOtpController::class, 'verify'])->name('organization.otp.verify');
Route::post('/organization/{organization}/otp/resend', [\App\Http\Controllers\OrganizationOtpController::class, 'resend'])->name('organization.otp.resend');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/forgot-password', [\App\Http\Controllers\PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [\App\Http\Controllers\PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [\App\Http\Controllers\PasswordResetController::class, 'reset'])->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/search', [SearchController::class, 'search'])->name('search');
    Route::get('/search/suggest', [SearchController::class, 'suggest'])->name('search.suggest');
    Route::get('/notifications/feed', [NotificationsController::class, 'feed'])->name('notifications.feed');
    Route::resource('/dashboard', DashboardController::class)->names([
        'index' => 'cms.dashboard.index',
        'create' => 'cms.dashboard.create',
        'store' => 'cms.dashboard.store',
        'show' => 'cms.dashboard.show',
        'edit' => 'cms.dashboard.edit',
        'update' => 'cms.dashboard.update',
        'destroy' => 'cms.dashboard.destroy',
    ]);

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('cms.admin.dashboard')
        ->middleware('permission:super_admin');

    Route::get('/admin/system-notifications', [AdminDashboardController::class, 'systemNotifications'])
        ->name('cms.admin.system-notifications')
        ->middleware('permission:super_admin');

    Route::get('/admin/organizations', [AdminDashboardController::class, 'organizations'])
        ->name('cms.admin.organizations')
        ->middleware('permission:super_admin');

    Route::get('/admin/organizations/{organization}/invoice', [AdminDashboardController::class, 'invoice'])
        ->name('cms.admin.organizations.invoice')
        ->middleware('permission:super_admin');

    Route::get('/admin/users', [AdminDashboardController::class, 'users'])
        ->name('cms.admin.users')
        ->middleware('permission:super_admin');

    // Super Admin Billing pages
    Route::match(['get','post'], '/admin/billing/history', [AdminBillingController::class, 'history'])
        ->name('cms.admin.billing.history')
        ->middleware('permission:super_admin');
    Route::get('/admin/billing/history/print', [AdminBillingController::class, 'historyPrint'])
        ->name('cms.admin.billing.history.print')
        ->middleware('permission:super_admin');
    Route::get('/admin/billing/settings', [AdminBillingController::class, 'settings'])
        ->name('cms.admin.billing.settings')
        ->middleware('permission:super_admin');
    Route::post('/admin/billing/settings/{organization}/update-expiry', [AdminBillingController::class, 'updateExpiry'])
        ->name('cms.admin.billing.settings.update')
        ->middleware('permission:super_admin');

    Route::resource('organization-form', OrganizationController::class)->middleware('permission:super_admin')->names([
        'index' => 'cms.organization-form.index',
        'create' => 'cms.organization-form.create',
        'store' => 'cms.organization-form.store',
        'show' => 'cms.organization-form.show',
        'edit' => 'cms.organization-form.edit',
        'update' => 'cms.organization-form.update',
        'destroy' => 'cms.organization-form.destroy',
    ]);

    Route::middleware('permission:families,families_list,families_view,families_create,families_edit,families_delete')->group(function () {
        Route::resource('family', FamilyController::class)->names([
            'index' => 'cms.family.index',
            'create' => 'cms.family.create',
            'store' => 'cms.family.store',
            'show' => 'cms.family.show',
            'edit' => 'cms.family.edit',
            'update' => 'cms.family.update',
            'destroy' => 'cms.family.destroy',
        ]);

        // AJAX helpers for family auto-fill and member CRUD
        Route::get('family/{family}/json', [FamilyController::class, 'json'])->name('cms.family.json');
        Route::post('family/{family}/members', [FamilyController::class, 'addMember'])->name('cms.family.members.add');
        Route::delete('family-members/{member}', [FamilyController::class, 'deleteMember'])->name('cms.family.members.delete');
        Route::post('family/quick-create', [FamilyController::class, 'quickCreate'])->name('cms.family.quick-create');
    });

    Route::middleware('permission:aid_programs,aid_programs_list,aid_programs_view,aid_programs_create,aid_programs_edit,aid_programs_delete')->group(function () {
        Route::resource('aid-program', AidProgramController::class)->names([
            'index' => 'cms.aid-program.index',
            'create' => 'cms.aid-program.create',
            'store' => 'cms.aid-program.store',
            'show' => 'cms.aid-program.show',
            'edit' => 'cms.aid-program.edit',
            'update' => 'cms.aid-program.update',
            'destroy' => 'cms.aid-program.destroy',
        ]);
    });

    // Place export route BEFORE resource to avoid conflict with the 'show' route
    Route::middleware('permission:financial,financial_list,financial_view,financial_create,financial_edit,financial_delete,financial_export')->group(function () {
        Route::get('financial-management/export', [FinancialManagementController::class, 'export'])
            ->name('cms.financial-management.export');
        Route::resource('financial-management', FinancialManagementController::class)->names([
            'index' => 'cms.financial-management.index',
            'create' => 'cms.financial-management.create',
            'store' => 'cms.financial-management.store',
            'show' => 'cms.financial-management.show',
            'edit' => 'cms.financial-management.edit',
            'update' => 'cms.financial-management.update',
            'destroy' => 'cms.financial-management.destroy',
        ]);
    });

    Route::middleware('permission:surveys,surveys_list,surveys_view,surveys_create,surveys_edit,surveys_delete')->group(function () {
        Route::resource('survey', SurveysController::class)->names([
            'index' => 'cms.survey.index',
            'create' => 'cms.survey.create',
            'store' => 'cms.survey.store',
            'show' => 'cms.survey.show',
            'edit' => 'cms.survey.edit',
            'update' => 'cms.survey.update',
            'destroy' => 'cms.survey.destroy',
        ]);
    });

    // Reports: define specific routes before resource to avoid conflicts
    Route::middleware('permission:reports,reports_list,reports_view,reports_download_all,reports_download,reports_export_csv,reports_download_pdf')->group(function () {
        Route::get('report/export', [ReportController::class, 'export'])->name('cms.report.export');
        Route::get('report/download-all', [ReportController::class, 'downloadAll'])->name('cms.report.downloadAll');
        Route::post('reports/generate', [ReportController::class, 'generate'])->name('cms.report.generate');
        // Backward-compat alias in case old cached views still post to report/generate
        Route::post('report/generate', [ReportController::class, 'generate']);
        Route::get('report/view', [ReportController::class, 'view'])->name('cms.report.view');

        Route::resource('report', ReportController::class)->names([
            'index' => 'cms.report.index',
            'create' => 'cms.report.create',
            'store' => 'cms.report.store',
            'show' => 'cms.report.show',
            'edit' => 'cms.report.edit',
            'update' => 'cms.report.update',
            'destroy' => 'cms.report.destroy',
        ]);
    });

    Route::middleware('permission:settings')->group(function () {
        Route::get('volunteer-settings', [VolunteerSettingsController::class, 'index'])->name('cms.volunteer-settings.index');
        Route::post('volunteer-settings/education-level', [VolunteerSettingsController::class, 'storeEducationLevel'])->name('cms.volunteer-settings.education-level.store');
        Route::patch('volunteer-settings/education-level/{educationLevel}', [VolunteerSettingsController::class, 'updateEducationLevel'])->name('cms.volunteer-settings.education-level.update');
        Route::delete('volunteer-settings/education-level/{educationLevel}', [VolunteerSettingsController::class, 'destroyEducationLevel'])->name('cms.volunteer-settings.education-level.destroy');
        Route::post('volunteer-settings/availability', [VolunteerSettingsController::class, 'storeAvailability'])->name('cms.volunteer-settings.availability.store');
        Route::patch('volunteer-settings/availability/{availability}', [VolunteerSettingsController::class, 'updateAvailability'])->name('cms.volunteer-settings.availability.update');
        Route::delete('volunteer-settings/availability/{availability}', [VolunteerSettingsController::class, 'destroyAvailability'])->name('cms.volunteer-settings.availability.destroy');
        Route::post('volunteer-settings/project-type', [VolunteerSettingsController::class, 'storeProjectType'])->name('cms.volunteer-settings.project-type.store');
        Route::patch('volunteer-settings/project-type/{projectType}', [VolunteerSettingsController::class, 'updateProjectType'])->name('cms.volunteer-settings.project-type.update');
        Route::delete('volunteer-settings/project-type/{projectType}', [VolunteerSettingsController::class, 'destroyProjectType'])->name('cms.volunteer-settings.project-type.destroy');
        Route::post('volunteer-settings/volunteer-role', [VolunteerSettingsController::class, 'storeVolunteerRole'])->name('cms.volunteer-settings.volunteer-role.store');
        Route::patch('volunteer-settings/volunteer-role/{volunteerRole}', [VolunteerSettingsController::class, 'updateVolunteerRole'])->name('cms.volunteer-settings.volunteer-role.update');
        Route::delete('volunteer-settings/volunteer-role/{volunteerRole}', [VolunteerSettingsController::class, 'destroyVolunteerRole'])->name('cms.volunteer-settings.volunteer-role.destroy');
    });

    Route::middleware('permission:volunteers,volunteers_view,volunteers_create,volunteers_edit,volunteers_delete')->group(function () {
        Route::resource('volunteer', VolunteerController::class)->names([
            'index' => 'cms.volunteer.index',
            'create' => 'cms.volunteer.create',
            'store' => 'cms.volunteer.store',
            'show' => 'cms.volunteer.show',
            'edit' => 'cms.volunteer.edit',
            'update' => 'cms.volunteer.update',
            'destroy' => 'cms.volunteer.destroy',
        ]);
    });

    Route::middleware('permission:settings')->group(function () {
        Route::resource('setting', SettingController::class)->names([
            'index' => 'cms.setting.index',
            'create' => 'cms.setting.create',
            'store' => 'cms.setting.store',
            'show' => 'cms.setting.show',
            'edit' => 'cms.setting.edit',
            'update' => 'cms.setting.update',
            'destroy' => 'cms.setting.destroy',
        ]);
        Route::post('setting/test-email', [SettingController::class, 'sendTestEmail'])->name('cms.setting.test-email');
    });

    // Profile page: accessible to all authenticated users
    Route::get('profile', [SettingController::class, 'profile'])->name('cms.profile.index');
    Route::post('profile/update', [SettingController::class, 'updateProfile'])->name('cms.setting.update-profile');
    Route::post('profile/change-password', [SettingController::class, 'changePassword'])->name('cms.setting.change-password');
});
