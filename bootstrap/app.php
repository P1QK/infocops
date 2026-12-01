<?php

use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            return back()->with(
                'error',
                'ไฟล์ที่อัปโหลดมีขนาดใหญ่เกินขีดจำกัดของเซิร์ฟเวอร์ (post_max_size = '.ini_get('post_max_size').', upload_max_filesize = '.ini_get('upload_max_filesize').') กรุณาลดขนาดไฟล์หรือขยายค่าใน php.ini'
            );
        });
    })->create();
