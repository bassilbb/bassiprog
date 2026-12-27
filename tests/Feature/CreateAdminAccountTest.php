<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class CreateAdminAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_an_admin_that_can_sign_in_with_its_generated_password(): void
    {
        $exitCode = Artisan::call('bassiprog:admin-account', [
            '--email' => 'admin@example.com',
        ]);
        $output = Artisan::output();

        $this->assertSame(0, $exitCode);
        $this->assertSame(
            1,
            preg_match('/Generated password \(shown once\): ([a-f0-9]{48})/', $output, $matches),
        );

        $administrator = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $this->assertTrue($administrator->is_admin);
        $this->assertNotSame($matches[1], $administrator->password);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.com',
            'password' => $matches[1],
        ])->assertRedirect(route('admin.projects.index'));

        $this->assertAuthenticatedAs($administrator);
    }

    public function test_command_does_not_promote_an_existing_regular_user(): void
    {
        $user = User::factory()->create(['email' => 'existing@example.com']);

        $exitCode = Artisan::call('bassiprog:admin-account', [
            '--email' => $user->email,
        ]);

        $this->assertSame(1, $exitCode);
        $this->assertFalse($user->fresh()->is_admin);
        $this->assertStringContainsString(
            'An account already uses this email.',
            Artisan::output(),
        );
    }
}
