<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_contact_page_posts_to_the_protected_contact_route(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('action="'.route('contact.store').'"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_guest_can_submit_a_contact_message_with_server_controlled_new_status(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Jan',
            'email' => 'jan@example.test',
            'phone' => '0705096313',
            'subject' => 'general',
            'message' => 'Please contact me about an AWCC service.',
            'status' => 'Replied',
        ]);

        $response
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $message = ContactMessage::sole();
        $this->assertSame('New', $message->status);
        $this->assertStringContainsString('Phone: 0705096313', $message->message);
    }

    public function test_public_contact_submission_validates_allowed_subjects_and_required_fields(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'subject' => 'admin-controlled-value',
                'message' => '',
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }
}
