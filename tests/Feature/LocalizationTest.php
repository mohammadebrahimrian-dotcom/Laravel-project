<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_selection_persists_in_session_and_updates_document_direction(): void
    {
        foreach ([
            'en' => 'ltr',
            'ps' => 'rtl',
            'fa' => 'rtl',
        ] as $locale => $direction) {
            $this->from(route('login'))
                ->post(route('locale.update'), ['locale' => $locale])
                ->assertRedirect(route('login'));

            $this->get(route('login'))
                ->assertOk()
                ->assertSee('<html lang="'.$locale.'" dir="'.$direction.'">', false);
        }
    }

    public function test_public_pages_use_localized_content_and_document_direction(): void
    {
        $pages = [
            '/index' => 'public.hero_title',
            '/features' => 'public.features_heading',
            '/customers' => 'public.customers_page_heading',
            '/simcards' => 'public.sim_cards_page_heading',
            '/billing' => 'public.billing_heading',
            '/contact' => 'public.contact_heading',
        ];

        foreach ([
            'en' => 'ltr',
            'ps' => 'rtl',
            'fa' => 'rtl',
        ] as $locale => $direction) {
            $this->post(route('locale.update'), ['locale' => $locale])
                ->assertRedirect('/');

            foreach ($pages as $path => $translationKey) {
                $this->get($path)
                    ->assertOk()
                    ->assertSee('<html lang="'.$locale.'" dir="'.$direction.'">', false)
                    ->assertSee(trans($translationKey, [], $locale));
            }
        }
    }

    public function test_unsupported_language_is_rejected_without_changing_the_active_locale(): void
    {
        $this->from(route('login'))
            ->post(route('locale.update'), ['locale' => 'unsupported'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('locale');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false);
    }

    public function test_employee_keeps_management_access_after_switching_to_dari(): void
    {
        $employee = User::factory()->create(['role' => 'Employee']);

        $this->from(route('login'))
            ->post(route('locale.update'), ['locale' => 'fa'])
            ->assertRedirect(route('login'));

        $this->actingAs($employee)
            ->get(route('manage.dashboard'))
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl">', false)
            ->assertSee('داشبورد');
    }

    public function test_customer_remains_forbidden_from_management_after_language_selection(): void
    {
        $customer = User::factory()->create(['role' => 'Customer']);

        $this->from(route('login'))
            ->post(route('locale.update'), ['locale' => 'ps'])
            ->assertRedirect(route('login'));

        $this->actingAs($customer)
            ->get(route('manage.dashboard'))
            ->assertForbidden();
    }

    public function test_dari_management_report_generates_a_downloadable_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->from(route('login'))
            ->post(route('locale.update'), ['locale' => 'fa'])
            ->assertRedirect(route('login'));

        $response = $this->actingAs($admin)
            ->get(route('manage.reports.export', ['format' => 'pdf']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition');

        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertStringContainsString(
            'AWCC-Management-Report-'.today()->toDateString().'.pdf',
            $response->headers->get('content-disposition'),
        );
    }
}
