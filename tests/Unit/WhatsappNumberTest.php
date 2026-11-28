<?php

namespace Tests\Unit;

use App\Services\WhatsappNumber;
use PHPUnit\Framework\TestCase;

class WhatsappNumberTest extends TestCase
{
    public function test_it_accepts_only_international_digit_numbers(): void
    {
        $this->assertSame('628123456789', WhatsappNumber::valid('628123456789'));
        foreach (['', '08123456789', '+628123456789', '62812/3456789', '123', '1234567890123456'] as $invalid) {
            $this->assertSame('', WhatsappNumber::valid($invalid));
        }
    }
}
