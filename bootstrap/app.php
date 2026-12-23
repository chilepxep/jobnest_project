<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request; 
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'employer.approved'  => \App\Http\Middleware\CheckEmployerApproved::class,
            'candidate.verified' => \App\Http\Middleware\EnsureCandidateVerified::class,
        ]);

        // 1. Chưa đăng nhập (middleware 'auth') -> rẽ nhánh đúng cổng đăng nhập
        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('candidate') || $request->is('candidate/*')) {
                return route('candidate.login');
            }

            return route('login');
        });

        // 2. Đã đăng nhập nhưng truy cập trang 'guest' (login/register) -> đẩy về đúng trang chủ theo role
        $middleware->redirectUsersTo(function (Request $request) {
            $role = $request->user()?->role;

            return match ($role) {
                'employer'  => '/employer/dashboard',
                'candidate' => route('candidate.home'),
                'admin'     => '/admin/dashboard',
                default     => '/',
            };
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            return redirect()->back()
                ->withInput($request->except('password', '_token'))
                ->with('error', 'Phiên làm việc đã hết hạn do bạn treo máy quá lâu. Vui lòng thao tác lại.');
        });
    })->create();