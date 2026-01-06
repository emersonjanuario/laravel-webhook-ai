<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Dashboard\LeadController as DashboardLeadController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard/leads', [DashboardLeadController::class, 'index'])
    ->name('dashboard.leads');

Route::get('/admin/leads', [AdminLeadController::class, 'index'])
    ->name('admin.leads');
