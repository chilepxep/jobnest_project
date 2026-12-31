<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\Auth\EmployerAuthController;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Employer\ApplicationController;
use App\Http\Controllers\Employer\ApplicationExportController;
use App\Http\Controllers\Employer\CandidateContactController;
use App\Http\Controllers\Employer\CompanyProfileController;
use App\Http\Controllers\Employer\PackageController;
use App\Http\Controllers\Candidate\HomeController as CandidateHomeController;
use App\Http\Controllers\Candidate\AuthController as CandidateAuthController;
use App\Http\Controllers\Candidate\JobController as CandidateJobController;
use App\Http\Controllers\Candidate\ProfileController as CandidateProfileController;
use App\Http\Controllers\Candidate\CvController as CandidateCvController;
use App\Http\Controllers\Candidate\CvBuilderController as CandidateCvBuilderController;
use App\Http\Controllers\Candidate\ApplicationController as CandidateApplicationController;
use App\Http\Controllers\Candidate\CompanyController as CandidateCompanyController;
use App\Http\Controllers\Candidate\ReportController as CandidateReportController;
use App\Http\Controllers\Candidate\NotificationController as CandidateNotificationController;
use App\Http\Controllers\Employer\NotificationController as EmployerNotificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\HomeController;


    Route::get('/', [\App\Http\Controllers\Candidate\HomeController::class, 'index'])
    ->name('candidate.home');

    Route::redirect('/candidate', '/');

    // 2. Trang chủ Nhà tuyển dụng chuyển sang
    Route::get('/tuyen-dung', [HomeController::class, 'index'])
    ->name('home');

// Cổng Người tìm việc
Route::prefix('candidate')->name('candidate.')->middleware('candidate.verified')->group(function () {
    Route::get('/', [CandidateHomeController::class, 'index'])->name('home');
    // Tìm kiếm & Chi tiết việc làm (Công khai)
        Route::get('/jobs', [CandidateJobController::class, 'index'])->name('jobs.index');
        Route::get('/jobs/{slug}', [CandidateJobController::class, 'show'])->name('jobs.show');
        // Công khai (khách & ứng viên đều xem được)
        Route::get('/companies', [CandidateCompanyController::class, 'index'])
            ->name('companies.index');
        Route::get('/companies/{slug}', [CandidateCompanyController::class, 'show'])
            ->name('companies.show');

        //yêu cầu đăng nhập tài khoản Ứng viên
        Route::middleware('auth')->group(function () {
            //Lưu công việc
            Route::get('/saved-jobs', [CandidateJobController::class, 'savedJobs'])
                ->name('saved-jobs.index');
            Route::post('/jobs/{job}/save', [CandidateJobController::class, 'toggleSave'])
                ->whereNumber('job')
                ->name('jobs.save');

                // Hồ sơ cá nhân ứng viên
            Route::prefix('profile')->name('profile.')->group(function () {
                Route::get('/', [CandidateProfileController::class, 'edit'])->name('edit');
                Route::put('/', [CandidateProfileController::class, 'update'])->name('update');
                Route::delete('/avatar', [CandidateProfileController::class, 'removeAvatar'])->name('avatar.destroy');

                // Kỹ năng chuyên môn
                Route::post('/skills', [CandidateProfileController::class, 'storeSkill'])->name('skills.store');
                Route::delete('/skills/{skill}', [CandidateProfileController::class, 'destroySkill'])
                    ->whereNumber('skill')
                    ->name('skills.destroy');

                // Kinh nghiệm làm việc
                Route::post('/experiences', [CandidateProfileController::class, 'storeExperience'])->name('experiences.store');
                Route::put('/experiences/{experience}', [CandidateProfileController::class, 'updateExperience'])
                    ->whereNumber('experience')
                    ->name('experiences.update');
                Route::delete('/experiences/{experience}', [CandidateProfileController::class, 'destroyExperience'])
                    ->whereNumber('experience')
                    ->name('experiences.destroy');

                // Quá trình học vấn
                Route::post('/educations', [CandidateProfileController::class, 'storeEducation'])->name('educations.store');
                Route::put('/educations/{education}', [CandidateProfileController::class, 'updateEducation'])
                    ->whereNumber('education')
                    ->name('educations.update');
                Route::delete('/educations/{education}', [CandidateProfileController::class, 'destroyEducation'])
                    ->whereNumber('education')
                    ->name('educations.destroy');
            });
            
             // Quản lý CV (Tải lên từ máy tính & Danh sách CV chung)
            Route::prefix('cvs')->name('cvs.')->group(function () {
                Route::get('/', [CandidateCvController::class, 'index'])->name('index');
                Route::post('/upload', [CandidateCvController::class, 'upload'])->name('upload');
                Route::patch('/{cv}/rename', [CandidateCvController::class, 'rename'])->whereNumber('cv')->name('rename');
                Route::patch('/{cv}/default', [CandidateCvController::class, 'setDefault'])->whereNumber('cv')->name('default');
                Route::patch('/{cv}/toggle-public', [CandidateCvController::class, 'togglePublic'])->whereNumber('cv')->name('toggle-public');
                Route::get('/{cv}/preview', [CandidateCvController::class, 'preview'])->whereNumber('cv')->name('preview');
                Route::get('/{cv}/download', [CandidateCvController::class, 'download'])->whereNumber('cv')->name('download');
                Route::delete('/{cv}', [CandidateCvController::class, 'destroy'])->whereNumber('cv')->name('destroy');
            });

            // Trình tạo CV Online theo mẫu
            Route::prefix('cv-builder')->name('cv-builder.')->group(function () {
                Route::get('/templates', [CandidateCvBuilderController::class, 'templates'])->name('templates');
                Route::get('/create', [CandidateCvBuilderController::class, 'create'])->name('create');
                Route::post('/', [CandidateCvBuilderController::class, 'store'])->name('store');
                Route::get('/{cv}/edit', [CandidateCvBuilderController::class, 'edit'])->whereNumber('cv')->name('edit');
                Route::put('/{cv}', [CandidateCvBuilderController::class, 'update'])->whereNumber('cv')->name('update');
                Route::get('/{cv}/preview', [CandidateCvBuilderController::class, 'preview'])->whereNumber('cv')->name('preview');
                Route::get('/{cv}/pdf', [CandidateCvBuilderController::class, 'pdf'])->whereNumber('cv')->name('pdf');
            });

            // Ứng tuyển việc làm & Lịch sử ứng tuyển
            Route::post('/jobs/{job}/apply', [CandidateApplicationController::class, 'store'])
                ->whereNumber('job')
                ->name('jobs.apply');

            Route::get('/applications', [CandidateApplicationController::class, 'index'])
                ->name('applications.index');

                //đánh giá và theo dõi công ty
            Route::post('/companies/{company}/follow', [CandidateCompanyController::class, 'toggleFollow'])
                ->whereNumber('company')
                ->name('companies.follow');

            Route::post('/companies/{company}/reviews', [CandidateCompanyController::class, 'storeReview'])
                ->whereNumber('company')
                ->name('companies.reviews.store');

            Route::get('/followed-companies', [CandidateCompanyController::class, 'followedCompanies'])
                ->name('followed-companies.index');

            Route::delete('/companies/{company}/reviews/{review}', [CandidateCompanyController::class, 'destroyReview'])
                ->whereNumber(['company', 'review'])
                ->name('companies.reviews.destroy');

                //cảnh báo và báo cáo việc làm 
            Route::get('/reports', [CandidateReportController::class, 'index'])
                ->name('reports.index');
            Route::post('/reports', [CandidateReportController::class, 'store'])
                ->name('reports.store');
            Route::delete('/reports/{report}', [CandidateReportController::class, 'destroy'])
                ->whereNumber('report')
                ->name('reports.destroy');

                //thông báo
                Route::get('/notifications', [CandidateNotificationController::class, 'index'])
                    ->name('notifications.index');
                Route::get('/notifications/{notification}/open', [CandidateNotificationController::class, 'open'])
                    ->whereNumber('notification')
                    ->name('notifications.open');
                Route::post('/notifications/{notification}/read', [CandidateNotificationController::class, 'markAsRead'])
                    ->whereNumber('notification')
                    ->name('notifications.read');
                Route::post('/notifications/read-all', [CandidateNotificationController::class, 'markAllAsRead'])
                    ->name('notifications.read-all');
                Route::delete('/notifications/{notification}', [CandidateNotificationController::class, 'destroy'])
                    ->whereNumber('notification')
                    ->name('notifications.destroy');
        });

    // Đăng ký ứng viên
    Route::middleware('guest')->group(function () {
        Route::get('/login', [CandidateAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [CandidateAuthController::class, 'login'])->name('login.submit');
        Route::get('/register', [CandidateAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [CandidateAuthController::class, 'register'])->name('register.submit');

        // Quên mật khẩu & Đặt lại mật khẩu
        Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
            ->name('password.request');
        Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
            ->middleware('throttle:3,1')
            ->name('password.email');
        Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
            ->name('password.reset');
        Route::post('/reset-password', [PasswordResetController::class, 'reset'])
            ->name('password.update');
    });
});

// Route lấy danh sách Quận/Huyện 
Route::get('/api/districts/{province_id}', [App\Http\Controllers\Auth\EmployerAuthController::class, 'getDistricts'])->name('api.districts');

// ==========================================
// 2. NHÓM GUEST (CHỈ DÀNH CHO NGƯỜI CHƯA ĐĂNG NHẬP)
// ==========================================
Route::middleware('guest')->group(function () {
    // Đăng nhập
    Route::get('/employer/login', [EmployerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/employer/login', [EmployerAuthController::class, 'login']);
    
    // Đăng ký Bước 1
    Route::get('/employer/register', [EmployerAuthController::class, 'showRegisterStep1'])->name('employer.register.step1');
    Route::post('/employer/register', [EmployerAuthController::class, 'processStep1']);

    // Đăng ký thông tin Công ty (Bước 2)
    Route::get('/register-company', [EmployerAuthController::class, 'showRegisterStep2'])->name('employer.register.step2');
    Route::post('/register-company', [EmployerAuthController::class, 'processStep2']);

    // Quên mật khẩu & Đặt lại mật khẩu - Nhà tuyển dụng
    Route::get('/employer/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
        ->name('employer.password.request');
    Route::post('/employer/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:3,1')
        ->name('employer.password.email');
    Route::get('/employer/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('employer.password.reset');
    Route::post('/employer/reset-password', [PasswordResetController::class, 'reset'])
        ->name('employer.password.update');
});


// ==========================================
// ROUTE XÁC THỰC KIỂM TRA PUBLIC
// ==========================================
Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
    $user = User::findOrFail($id);

    if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
        abort(403, 'Đường dẫn xác thực không hợp lệ hoặc đã bị thay đổi.');
    }

    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
        event(new Verified($user));
        $message = '🎉 Tuyệt vời! Bạn đã xác thực email thành công.';
    } else {
        $message = 'Tài khoản của bạn đã được xác thực từ trước.';
    }

    Auth::login($user);

    // Rẽ nhánh theo vai trò sau khi xác thực xong
    if ($user->role === 'candidate') {
        return redirect()->route('candidate.home')->with('success', $message);
    }

    return redirect()->route('employer.pending')->with('success', $message);
})->middleware(['signed'])->name('verification.verify');

// ==========================================
// 3. NHÓM AUTH (BẮT BUỘC PHẢI ĐĂNG NHẬP)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Đăng xuất riêng cho ứng viên
    Route::post('/candidate/logout', [CandidateAuthController::class, 'logout'])
        ->name('candidate.logout');
        
    // Đăng xuất
    Route::post('/logout', [EmployerAuthController::class, 'logout'])->name('logout');

    //Xác thực mail
    Route::get('/email/verify', function (Request $request) {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $user->role === 'candidate'
                ? redirect()->route('candidate.home')
                : redirect()->route('employer.pending');
        }

        if ($user->role === 'candidate') {
            return view('candidate.auth.verify-email');
        }

        return view('auth.verify-email');
    })->name('verification.notice');

    // Đổi email khi chưa xác thực
    Route::post('/candidate/email/change', [CandidateAuthController::class, 'changeEmail'])
        ->middleware(['throttle:3,1'])
        ->name('candidate.verification.change-email');

   Route::post('/email/change', [\App\Http\Controllers\Auth\EmployerAuthController::class, 'changeEmail'])->name('verification.change-email');
    

    // 3. Xử lý nút "Gửi lại email xác thực"
    Route::post('/email/verification-notification', function (Request $request) {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            $redirectRoute = $user->role === 'candidate' ? 'candidate.home' : 'employer.pending';
            return redirect()->route($redirectRoute)
                ->with('success', 'Tài khoản của bạn đã được xác thực trước đó!');
        }

        $user->sendEmailVerificationNotification();
        return back()->with('status', 'verification-link-sent');
    })->middleware(['throttle:3,1'])->name('verification.send');
    

    // Khu vực dành riêng cho Nhà tuyển dụng
    Route::prefix('employer')->name('employer.')->group(function () {
           
        // 3. Nhóm yêu cầu Admin Duyệt (Đã login, ĐÃ verify mail)
            Route::middleware(['auth', 'verified'])->group(function () {
                Route::get('/pending-approval', [EmployerAuthController::class, 'showStep3Pending'])->name('pending');

                //quản lý thông tin công ty
                Route::get('/company', [CompanyProfileController::class, 'edit'])->name('company.edit');
                Route::put('/company', [CompanyProfileController::class, 'update'])->name('company.update');
            });
        
        // Dashboard
        Route::middleware(['employer.approved', 'verified'])->group(function () {

            Route::get('/dashboard', [App\Http\Controllers\Employer\DashboardController::class, 'index'])->name('dashboard');
            
            // Quản lý Tin tuyển dụng (3 trang theo menu Sidebar)
            Route::get('/jobs/active', [App\Http\Controllers\Employer\JobController::class, 'activeJobs'])->name('jobs.active');
            Route::get('/jobs/paused', [App\Http\Controllers\Employer\JobController::class, 'pausedJobs'])->name('jobs.paused');
            Route::get('/jobs/expired', [App\Http\Controllers\Employer\JobController::class, 'expiredJobs'])->name('jobs.expired');
            Route::get('/jobs/promotions', [App\Http\Controllers\Employer\JobController::class, 'promotions'])->name('jobs.promotions');

            // Tạo mới, Xem, Sửa, Xóa & Đổi trạng thái nhanh
            Route::get('/jobs/create', [App\Http\Controllers\Employer\JobController::class, 'create'])->name('jobs.create');
            Route::post('/jobs', [App\Http\Controllers\Employer\JobController::class, 'store'])->name('jobs.store');
            Route::get('/jobs/{job}', [App\Http\Controllers\Employer\JobController::class, 'show'])->name('jobs.show');
            Route::get('/jobs/{job}/edit', [App\Http\Controllers\Employer\JobController::class, 'edit'])->name('jobs.edit');
            Route::put('/jobs/{job}', [App\Http\Controllers\Employer\JobController::class, 'update'])->name('jobs.update');
            Route::patch('/jobs/{job}/status', [App\Http\Controllers\Employer\JobController::class, 'changeStatus'])->name('jobs.status');
            Route::delete('/jobs/{job}', [App\Http\Controllers\Employer\JobController::class, 'destroy'])->name('jobs.destroy');
            Route::post('/jobs/{job}/unlock-full-cv', [App\Http\Controllers\Employer\JobController::class, 'unlockFullCv'])->name('jobs.unlock-full-cv');
            Route::post('/jobs/{job}/boost', [App\Http\Controllers\Employer\JobController::class, 'boost'])->name('jobs.boost');

            

            //Quản lý ứng viên
            Route::prefix('/applications')->name('applications.')->group(function () {
                // 1. Các route tĩnh đặt trên cùng
                Route::get('/', [ApplicationController::class, 'index'])->name('index');

                Route::get('/export', [ApplicationExportController::class, 'index'])->name('export.index');
                Route::post('/export/precheck', [ApplicationExportController::class, 'precheck'])->name('export.precheck');
                Route::post('/export/list', [ApplicationExportController::class, 'exportList'])->name('export.list');
                Route::post('/export/cvs', [ApplicationExportController::class, 'exportCvs'])->name('export.cvs');
                Route::get('/by-job/{job}', [ApplicationExportController::class, 'jobApplications'])->name('by-job');
                

                Route::get('/contact', [CandidateContactController::class, 'index'])->name('contact.index');

                Route::get('/{application}', [ApplicationController::class, 'show'])->name('show');
                Route::get('/{application}/popup', [ApplicationExportController::class, 'applicationPopup'])->name('popup');
                Route::patch('/{application}/status', [ApplicationController::class, 'updateStatus'])->name('update-status');
                Route::get('/{application}/cv', [ApplicationController::class, 'viewCv'])->name('cv');
                Route::post('/{application}/contact-email', [CandidateContactController::class, 'sendEmail'])->name('contact-email');
                
            });

                //quản lý dịch vụ
                Route::prefix('packages')->name('packages.')->group(function () {
                    Route::get('/', [PackageController::class, 'index'])->name('index');
                    Route::get('/my-packages', [PackageController::class, 'myPackages'])->name('my');
                    Route::post('/{package}/order', [PackageController::class, 'storeOrder'])->name('order.store');

                    Route::get('/orders/{order}', [PackageController::class, 'showOrder'])->name('orders.show');
                    Route::patch('/orders/{order}/payment-method', [PackageController::class, 'changePaymentMethod'])->name('orders.payment-method');
                    Route::post('/orders/{order}/cancel', [PackageController::class, 'cancelOrder'])->name('orders.cancel');
                    Route::post('/orders/{order}/simulate-pay', [PackageController::class, 'simulatePay'])->name('orders.simulate-pay');
                });

                //tìm kiếm ứng viên
                Route::prefix('/candidates')->name('candidates.')->group(function () {
                    Route::get('/unlocked', [ApplicationController::class, 'unlocked'])->name('unlocked');
                    Route::get('/', [App\Http\Controllers\Employer\CandidateSearchController::class, 'index'])->name('index');
                    Route::get('/{candidate}', [App\Http\Controllers\Employer\CandidateSearchController::class, 'show'])->name('show');
                    Route::post('/{candidate}/unlock', [App\Http\Controllers\Employer\CandidateSearchController::class, 'unlock'])->name('unlock');
                    Route::post('/{application}/unlock-cv', [ApplicationController::class, 'unlockCv'])->name('unlock-cv');
                });

                //hồ sơ nhà tuyển dụng
                Route::prefix('/profile')->name('profile.')->group(function () {
                    Route::get('/', [App\Http\Controllers\Employer\ProfileController::class, 'edit'])->name('edit');
                    Route::put('/', [App\Http\Controllers\Employer\ProfileController::class, 'update'])->name('update');
                    Route::put('/password', [App\Http\Controllers\Employer\ProfileController::class, 'updatePassword'])->name('password');
                    Route::delete('/avatar', [App\Http\Controllers\Employer\ProfileController::class, 'removeAvatar'])->name('avatar.destroy');
                });

                //Hỗ trợ
                Route::get('/support', [App\Http\Controllers\Employer\SupportController::class, 'index'])->name('support.index');
                Route::post('/support', [App\Http\Controllers\Employer\SupportController::class, 'store'])->name('support.store');

                //thông báo
                Route::get('/notifications', [EmployerNotificationController::class, 'index'])
                    ->name('notifications.index');
                Route::get('/notifications/{notification}/open', [EmployerNotificationController::class, 'open'])
                    ->whereNumber('notification')
                    ->name('notifications.open');
                Route::post('/notifications/{notification}/read', [EmployerNotificationController::class, 'markAsRead'])
                    ->whereNumber('notification')
                    ->name('notifications.read');
                Route::post('/notifications/read-all', [EmployerNotificationController::class, 'markAllAsRead'])
                    ->name('notifications.read-all');
                Route::delete('/notifications/{notification}', [EmployerNotificationController::class, 'destroy'])
                    ->whereNumber('notification')
                    ->name('notifications.destroy');
            });

        
    }); // Kết thúc nhóm prefix employer
    
}); // Kết thúc nhóm auth