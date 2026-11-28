<?php

namespace Tests\Feature;

use App\Models\StoreContentSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class WhatsappConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_and_empty_configuration_do_not_create_a_whatsapp_number(): void
    {
        foreach (['', '62812/invalid'] as $number) {
            config(['services.whatsapp.number' => $number]);
            $this->get('/missing-page')->assertInertia(fn (Assert $page) => $page->where('storeSocial.whatsappNumber', ''));
        }
    }

    public function test_setting_is_validated_as_well_as_configuration(): void
    {
        config(['services.whatsapp.number' => '628123456789']);
        $this->get('/missing-page')->assertInertia(fn (Assert $page) => $page->where('storeSocial.whatsappNumber', '628123456789'));
        StoreContentSetting::putValue('whatsapp_number', '08123456789');
        $this->get('/missing-page')->assertInertia(fn (Assert $page) => $page->where('storeSocial.whatsappNumber', ''));
        StoreContentSetting::putValue('whatsapp_number', '628765432109');
        $this->get('/missing-page')->assertInertia(fn (Assert $page) => $page->where('storeSocial.whatsappNumber', '628765432109'));
    }
}
