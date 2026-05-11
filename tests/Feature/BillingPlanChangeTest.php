<?php

namespace Tests\Feature;

use App\Mail\PlanChangeDecisionMail;
use App\Models\PlanChangeRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BillingPlanChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_admin_plan_requests_page(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
        ]);

        $response = $this->actingAs($user)->get(route('admin.plan-requests.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_approve_pending_review_request_and_user_plan_updates(): void
    {
        Mail::fake();

        $admin = User::factory()->admin()->create();
        $targetUser = User::factory()->create([
            'plan' => 'gold',
        ]);

        $requestItem = PlanChangeRequest::query()->create([
            'user_id' => $targetUser->id,
            'current_plan' => 'gold',
            'target_plan' => 'bronze',
            'status' => 'pending_review',
            'amount' => 29,
            'currency' => 'USD',
            'reference' => "UPG-{$targetUser->id}-1001",
            'payment_method' => 'fib',
            'payment_code' => '123456',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($admin)->post(route('admin.plan-requests.approve', $requestItem));

        $response->assertRedirect(route('admin.plan-requests.index'));

        $this->assertDatabaseHas('plan_change_requests', [
            'id' => $requestItem->id,
            'status' => 'approved',
            'reviewed_by' => $admin->id,
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'plan' => 'bronze',
        ]);

        Mail::assertSent(PlanChangeDecisionMail::class, function (PlanChangeDecisionMail $mail) use ($requestItem) {
            return $mail->requestItem->id === $requestItem->id && $mail->approved === true;
        });
    }

    public function test_admin_can_reject_pending_review_request_and_store_reason(): void
    {
        Mail::fake();

        $admin = User::factory()->admin()->create();
        $targetUser = User::factory()->create([
            'plan' => 'bronze',
        ]);

        $requestItem = PlanChangeRequest::query()->create([
            'user_id' => $targetUser->id,
            'current_plan' => 'bronze',
            'target_plan' => 'platinum',
            'status' => 'pending_review',
            'amount' => 79,
            'currency' => 'USD',
            'reference' => "UPG-{$targetUser->id}-2002",
            'payment_method' => 'fib',
            'payment_code' => '654321',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($admin)->post(route('admin.plan-requests.reject', $requestItem), [
            'rejected_reason' => 'Receipt does not match the transfer amount.',
        ]);

        $response->assertRedirect(route('admin.plan-requests.index'));

        $this->assertDatabaseHas('plan_change_requests', [
            'id' => $requestItem->id,
            'status' => 'rejected',
            'reviewed_by' => $admin->id,
            'rejected_reason' => 'Receipt does not match the transfer amount.',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'plan' => 'bronze',
        ]);

        Mail::assertSent(PlanChangeDecisionMail::class, function (PlanChangeDecisionMail $mail) use ($requestItem) {
            return $mail->requestItem->id === $requestItem->id && $mail->approved === false;
        });
    }
}
