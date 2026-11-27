<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateStoreSettingsRequest;
use App\Models\StoreContentSetting;
use App\Services\Admin\StoreContentManager;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class StoreSettingsController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/settings/Index', [
            'paymentSettings' => StoreContentSetting::paymentSettings(),
            'bankTransferSettings' => StoreContentSetting::bankTransferSettings(),
            'shippingSettings' => StoreContentSetting::shippingSettings(),
            'weekdaySaleSettings' => StoreContentSetting::weekdaySaleSettings(),
            'couriers' => StoreContentSetting::COURIERS,
            'midtransChannels' => StoreContentSetting::MIDTRANS_CHANNELS,
        ]);
    }

    public function update(UpdateStoreSettingsRequest $request, StoreContentManager $settings): RedirectResponse
    {
        $settings->saveSettings($request->validated());

        return back()->with('success', 'Pengaturan toko disimpan.');
    }
}
