<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CallController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EmailController;
use App\Http\Controllers\Api\EmailTemplateController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\ReminderController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::post('/auth/login', [AuthController::class, 'login']);

// Webhooks (Public but should be verified by tokens/signatures)
Route::post('/webhooks/mailgun', [WebhookController::class, 'mailgun']);
Route::post('/webhooks/sendgrid', [WebhookController::class, 'sendgrid']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // Leads
    Route::apiResource('leads', LeadController::class);

    // Calls (nested under leads for creation/listing)
    Route::get('/leads/{lead}/calls', [CallController::class, 'index']);
    Route::post('/leads/{lead}/calls', [CallController::class, 'store']);
    Route::get('/calls/{call}', [CallController::class, 'show']);

    // Appointments (nested under leads for creation/listing)
    Route::get('/leads/{lead}/appointments', [AppointmentController::class, 'index']);
    Route::post('/leads/{lead}/appointments', [AppointmentController::class, 'store']);
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'update']);

    // Email Templates
    Route::apiResource('email-templates', EmailTemplateController::class);
    Route::post('/email-templates/{emailTemplate}/preview', [EmailTemplateController::class, 'preview']);
    Route::post('/email-templates/{emailTemplate}/test-send', [EmailTemplateController::class, 'testSend']);

    // Emails
    Route::get('/emails', [EmailController::class, 'index']);
    Route::get('/leads/{lead}/emails', [EmailController::class, 'indexForLead']);
    Route::post('/leads/{lead}/send-email', [EmailController::class, 'send']);

    // Reminders
    Route::get('/reminders', [ReminderController::class, 'index']);
    Route::post('/leads/{lead}/reminders', [ReminderController::class, 'store']);
    Route::delete('/reminders/{reminder}', [ReminderController::class, 'destroy']);
    Route::post('/reminders/run', [ReminderController::class, 'run']);
});
