<?php

namespace Tests\Feature;

use App\Mail\ProjectEnquiryReceived;
use App\Models\ContactEnquiry;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactEnquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_does_not_render_budget_or_timeline_fields(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertDontSee('Project Budget')
            ->assertDontSee('name="budget"', false)
            ->assertDontSee('Project Timeline')
            ->assertDontSee('name="timeline"', false);
    }

    public function test_contact_enquiry_is_validated_and_saved(): void
    {
        Mail::fake();
        config(['company.enquiry_notification_email' => 'notifications@example.com']);
        $unsafeContent = '<script>alert(1)</script>';

        $response = $this->post('/contact', [
            'name' => $unsafeContent,
            'company' => $unsafeContent,
            'email' => 'jane@example.com',
            'service' => 'Business Process Automation',
            'message' => $unsafeContent,
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_enquiries', [
            'name' => $unsafeContent,
            'email' => 'jane@example.com',
            'service' => 'Business Process Automation',
        ]);

        Mail::assertSent(ProjectEnquiryReceived::class, function (ProjectEnquiryReceived $mail) use ($unsafeContent): bool {
            $renderedMail = $mail->render();

            $this->assertStringContainsString('&lt;script&gt;', $renderedMail);
            $this->assertStringNotContainsString($unsafeContent, $renderedMail);

            return $mail->hasTo('notifications@example.com')
                && $mail->enquiry->email === 'jane@example.com';
        });
    }

    public function test_contact_enquiry_rejects_invalid_email_and_unapproved_service(): void
    {
        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Jane Example',
            'email' => 'not-an-email',
            'service' => 'Unsupported service',
            'message' => 'A project enquiry.',
        ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHasErrors(['email', 'service']);
        $this->assertSame(0, ContactEnquiry::count());
    }

    public function test_administrator_can_update_an_enquiry_workflow(): void
    {
        $administrator = User::factory()->create(['is_admin' => true]);
        $enquiry = ContactEnquiry::create([
            'name' => 'Jane Example',
            'email' => 'jane@example.com',
            'service' => 'Technology Consulting',
            'message' => 'A project enquiry.',
        ]);

        $this->actingAs($administrator)
            ->patch(route('admin.enquiries.update', $enquiry), [
                'status' => 'follow_up',
                'assigned_to' => $administrator->id,
                'follow_up_at' => '2026-12-30 10:30',
                'internal_notes' => 'Send architecture questionnaire.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_enquiries', [
            'id' => $enquiry->id,
            'status' => 'follow_up',
            'assigned_to' => $administrator->id,
            'internal_notes' => 'Send architecture questionnaire.',
        ]);

        $this->actingAs($administrator)
            ->get(route('admin.enquiries.index'))
            ->assertOk()
            ->assertSee('Workspace overview')
            ->assertSee('follow_up', false);
    }

    public function test_security_headers_are_added_to_public_responses(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_visitor_can_subscribe_to_updates_once(): void
    {
        $this->from('/')
            ->post(route('newsletter.store'), ['email' => 'reader@example.com'])
            ->assertRedirect('/')
            ->assertSessionHas('newsletter_success');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader@example.com',
        ]);

        $this->from('/')
            ->post(route('newsletter.store'), ['email' => 'reader@example.com'])
            ->assertRedirect('/')
            ->assertSessionHasErrors('email');

        $this->assertSame(1, NewsletterSubscriber::count());
    }
}
