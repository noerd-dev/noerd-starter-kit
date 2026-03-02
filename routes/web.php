<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

// Noerd Demo
Route::group(['middleware' => ['auth', 'verified', 'web']], function (): void {
    Route::livewire('demo-customers', 'demo-customers-list')->name('demo-customers');
    Route::livewire('demo-customer/{modelId}', 'demo-customer-detail')->name('demo-customer.detail');
});
