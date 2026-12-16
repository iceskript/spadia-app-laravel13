<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_change_is_requested_through_an_email_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('profile.password-reset-link'));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status', 'password-reset-link-sent');

        Notification::assertSentTo($user, ResetPassword::class);
        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_direct_password_update_route_is_not_available(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/password')->assertNotFound();
    }
}
