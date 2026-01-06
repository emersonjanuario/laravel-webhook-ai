<?php

use App\Http\Controllers\Api\WebhookLeadController;

Route::post('/webhook/lead', [WebhookLeadController::class, 'store']);
