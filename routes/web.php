<?php

use App\Enums\UserRole;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailOtpVerificationController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('landing');

Route::get('/docs/api', \App\Http\Controllers\Docs\ApiDocumentationController::class)->name('docs.api');

Route::get('/serve.js', [\App\Http\Controllers\AdServing\AdServingController::class, 'script'])->name('ads.script');
Route::post('/ads/impression', [\App\Http\Controllers\AdServing\AdServingController::class, 'impression'])->name('ads.impression');
Route::get('/ads/click/{token}', [\App\Http\Controllers\AdServing\AdServingController::class, 'click'])->name('ads.click');

Route::post('/billing/deposits/checkout', \App\Http\Controllers\Payments\DepositCheckoutController::class)
    ->middleware(['auth', 'verified', 'role:' . UserRole::Advertiser->value])
    ->name('billing.deposits.checkout');

Route::post('/webhooks/payments/{gateway}', \App\Http\Controllers\Payments\WebhookController::class)
    ->name('webhooks.payments');

Route::middleware(['auth', 'verified'])->prefix('analytics')->name('analytics.')->group(function () {
    Route::get('/overview', [\App\Http\Controllers\Analytics\AnalyticsController::class, 'overview'])->name('overview');
});

Route::middleware('guest')->group(function () {
    Route::get('/register/advertiser', [RegisteredUserController::class, 'createAdvertiser'])->name('register.advertiser');
    Route::post('/register/advertiser', [RegisteredUserController::class, 'storeAdvertiser']);

    Route::get('/register/publisher', [RegisteredUserController::class, 'createPublisher'])->name('register.publisher');
    Route::post('/register/publisher', [RegisteredUserController::class, 'storePublisher']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/verify-otp', [EmailOtpVerificationController::class, 'notice'])->name('verification.otp.notice');
    Route::post('/verify-otp', [EmailOtpVerificationController::class, 'verify'])->name('verification.otp.verify');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function () {
    return redirect(RouteServiceProvider::dashboardFor(request()->user()));
})->middleware(['auth', 'verified'])->name('dashboard.redirect');

Route::middleware(['auth', 'verified', 'role:' . UserRole::Advertiser->value])->prefix('advertiser')->name('advertiser.')->group(function () {
    Route::get('/dashboard', \App\Http\Controllers\Advertiser\DashboardController::class)->name('dashboard');

    Route::get('/campaigns', [\App\Http\Controllers\Advertiser\CampaignController::class, 'index'])->name('campaigns.index');
    Route::get('/campaigns/create', [\App\Http\Controllers\Advertiser\CampaignController::class, 'create'])->name('campaigns.create');
    Route::post('/campaigns', [\App\Http\Controllers\Advertiser\CampaignController::class, 'store'])->name('campaigns.store');
    Route::patch('/campaigns/{campaign}/status', [\App\Http\Controllers\Advertiser\CampaignController::class, 'updateStatus'])->name('campaigns.status.update');

    Route::get('/deposits', [\App\Http\Controllers\Advertiser\DepositController::class, 'index'])->name('deposits.index');
    Route::get('/deposits/create', [\App\Http\Controllers\Advertiser\DepositController::class, 'create'])->name('deposits.create');
    Route::post('/deposits', [\App\Http\Controllers\Advertiser\DepositController::class, 'store'])->name('deposits.store');

    Route::get('/reports', [\App\Http\Controllers\Advertiser\ReportController::class, 'index'])->name('reports.index');
});

Route::middleware(['auth', 'verified', 'role:' . UserRole::Publisher->value])->prefix('publisher')->name('publisher.')->group(function () {
    Route::get('/dashboard', \App\Http\Controllers\Publisher\DashboardController::class)->name('dashboard');

    Route::get('/domains', [\App\Http\Controllers\Publisher\DomainController::class, 'index'])->name('domains.index');
    Route::get('/domains/create', [\App\Http\Controllers\Publisher\DomainController::class, 'create'])->name('domains.create');
    Route::post('/domains', [\App\Http\Controllers\Publisher\DomainController::class, 'store'])->name('domains.store');
    Route::patch('/domains/{domain}/verify', [\App\Http\Controllers\Publisher\DomainController::class, 'verify'])->name('domains.verify');

    Route::get('/zones', [\App\Http\Controllers\Publisher\ZoneController::class, 'index'])->name('zones.index');
    Route::get('/zones/create', [\App\Http\Controllers\Publisher\ZoneController::class, 'create'])->name('zones.create');
    Route::post('/zones', [\App\Http\Controllers\Publisher\ZoneController::class, 'store'])->name('zones.store');

    Route::get('/earnings', [\App\Http\Controllers\Publisher\EarningsController::class, 'index'])->name('earnings.index');
    Route::get('/earnings/withdrawals/create', [\App\Http\Controllers\Publisher\EarningsController::class, 'createWithdrawal'])->name('earnings.withdrawals.create');
    Route::post('/earnings/withdrawals', [\App\Http\Controllers\Publisher\EarningsController::class, 'storeWithdrawal'])->name('earnings.withdrawals.store');

    Route::get('/reports', [\App\Http\Controllers\Publisher\ReportController::class, 'index'])->name('reports.index');
});

Route::middleware(['auth', 'verified', 'role:' . UserRole::Admin->value])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', \App\Http\Controllers\Admin\DashboardController::class)->name('dashboard');
    Route::get('/advertisers', [\App\Http\Controllers\Admin\AdvertiserController::class, 'index'])->name('advertisers.index');
    Route::patch('/advertisers/{advertiser}/status', [\App\Http\Controllers\Admin\AdvertiserController::class, 'updateStatus'])->name('advertisers.status.update');
    Route::get('/publishers', [\App\Http\Controllers\Admin\PublisherController::class, 'index'])->name('publishers.index');
    Route::patch('/publishers/{publisher}/status', [\App\Http\Controllers\Admin\PublisherController::class, 'updateStatus'])->name('publishers.status.update');
    Route::get('/campaigns', [\App\Http\Controllers\Admin\CampaignController::class, 'index'])->name('campaigns.index');
    Route::patch('/campaigns/{campaign}/review', [\App\Http\Controllers\Admin\CampaignController::class, 'review'])->name('campaigns.review');
    Route::get('/finance', [\App\Http\Controllers\Admin\FinanceController::class, 'index'])->name('finance.index');
    Route::patch('/finance/deposits/{deposit}', [\App\Http\Controllers\Admin\FinanceController::class, 'updateDeposit'])->name('finance.deposits.update');
    Route::patch('/finance/withdrawals/{withdrawal}', [\App\Http\Controllers\Admin\FinanceController::class, 'updateWithdrawal'])->name('finance.withdrawals.update');
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'store'])->name('settings.store');
    Route::get('/fraud', [\App\Http\Controllers\Admin\FraudController::class, 'index'])->name('fraud.index');
    Route::post('/fraud/blacklist', [\App\Http\Controllers\Admin\FraudController::class, 'storeBlacklist'])->name('fraud.blacklist.store');
});
