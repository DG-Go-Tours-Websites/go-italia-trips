<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_sign_up_saves_once_and_bots_and_bad_addresses_do_not(): void
    {
        $this->post('/subscribe', ['email' => 'A@Example.com'])->assertSessionHas('subscribed');
        $this->post('/subscribe', ['email' => 'a@example.com'])->assertSessionHas('subscribed');
        $this->assertDatabaseCount('newsletter_subscribers', 1);
        $this->post('/subscribe', ['email' => 'bot@example.com', 'contact_url' => 'x'])->assertSessionHas('subscribed');
        $this->assertDatabaseCount('newsletter_subscribers', 1);
    }

    public function test_invalid_email_is_rejected_and_only_admins_can_export(): void
    {
        $this->post('/subscribe', ['email' => 'nope'])->assertSessionHasErrors('email', null, 'newsletter');
        $this->get('/admin/subscribers/export')->assertRedirect('/admin/login');
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery', 'role' => 'admin']);
        $this->actingAs($admin, 'admin')->get('/admin/subscribers/export')->assertOk();
    }
}
