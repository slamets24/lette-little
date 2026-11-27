<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentProofTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        config(['filesystems.payment_proof_disk' => 'local']);
        Mail::fake();
    }

    public function test_owner_can_upload_private_proof_and_other_users_cannot_read_it(): void
    {
        $owner = User::factory()->create();
        $order = $this->bankOrder($owner);
        $this->actingAs($owner)->post(route('orders.payment-proof.store', $order), ['proof' => UploadedFile::fake()->image('proof.png')])
            ->assertRedirect()->assertSessionHasNoErrors();
        $order->refresh();
        Storage::disk('local')->assertExists($order->payment_proof_path);
        $this->get(route('orders.payment-proof.show', $order))->assertOk();
        $this->actingAs(User::factory()->create())->get(route('orders.payment-proof.show', $order))->assertNotFound();
        $this->post(route('orders.payment-proof.store', $order), ['proof' => UploadedFile::fake()->image('x.png')])->assertForbidden();
    }

    public function test_guest_checkout_session_can_upload_but_unknown_sessions_cannot(): void
    {
        $order = $this->bankOrder();
        $this->post(route('orders.payment-proof.store', $order), ['proof' => UploadedFile::fake()->image('x.png')])->assertForbidden();
        $this->withSession(['completed_order_ids' => [$order->id]])
            ->post(route('orders.payment-proof.store', $order), ['proof' => UploadedFile::fake()->image('x.png')])
            ->assertRedirect()->assertSessionHasNoErrors();
    }

    public function test_admin_can_reject_and_customer_can_resubmit_then_admin_can_approve(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $order = $this->bankOrder($owner);
        $this->actingAs($owner)->post(route('orders.payment-proof.store', $order), ['proof' => UploadedFile::fake()->image('first.png')])->assertRedirect();
        $oldPath = $order->refresh()->payment_proof_path;
        $this->post(route('admin.orders.payment-proof.approve', $order))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.orders.payment-proof.reject', $order), ['reason' => 'Nominal transfer belum sesuai.'])->assertRedirect();
        $this->assertSame(OrderStatus::PendingPayment, $order->refresh()->status);
        $this->assertSame('Nominal transfer belum sesuai.', $order->payment_proof_rejection_reason);
        $this->post(route('admin.orders.payment-proof.approve', $order))->assertSessionHasErrors('proof');
        $this->actingAs($owner)->post(route('orders.payment-proof.store', $order), ['proof' => UploadedFile::fake()->image('second.png')])->assertRedirect();
        Storage::disk('local')->assertMissing($oldPath);
        $this->actingAs($admin)->post(route('admin.orders.payment-proof.approve', $order))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame(OrderStatus::Paid, $order->refresh()->status);
        $this->assertSame(PaymentStatus::Completed, $order->payment->status);
    }

    public function test_upload_rejects_non_image_or_pdf_and_paid_or_gateway_orders(): void
    {
        $owner = User::factory()->create();
        $order = $this->bankOrder($owner);
        $this->actingAs($owner)->post(route('orders.payment-proof.store', $order), ['proof' => UploadedFile::fake()->create('program.php', 1, 'text/plain')])
            ->assertSessionHasErrors('proof');
        $order->payment->update(['provider' => 'midtrans']);
        $this->post(route('orders.payment-proof.store', $order), ['proof' => UploadedFile::fake()->image('x.png')])->assertSessionHasErrors('proof');
        $order->payment->update(['provider' => 'bank_transfer', 'status' => PaymentStatus::Completed]);
        $order->update(['status' => OrderStatus::Paid]);
        $this->post(route('orders.payment-proof.store', $order), ['proof' => UploadedFile::fake()->image('x.png')])->assertSessionHasErrors('proof');
    }

    private function bankOrder(?User $owner = null): Order
    {
        $order = Order::factory()->create(['user_id' => $owner?->id]);
        Payment::factory()->for($order)->create(['provider' => 'bank_transfer']);

        return $order;
    }
}
