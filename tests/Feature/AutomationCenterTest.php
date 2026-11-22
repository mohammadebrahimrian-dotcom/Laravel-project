<?php

namespace Tests\Feature;

use App\Models\Billing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AutomationCenterTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_admin_can_access_read_only_production_automation_center(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);

        $this->actingAs($admin)
            ->get(route('manage.automation.index'))
            ->assertOk()
            ->assertSee('Unattended automation status')
            ->assertSee('No manual actions')
            ->assertSee('Expiration and customer reminders')
            ->assertSee('Verified network activity monitoring')
            ->assertSee('Overdue detection and Admin escalation')
            ->assertSee('Queue Health')
            ->assertSee('Automatic scheduler executions')
            ->assertSee('Scheduled workflow calendar')
            ->assertSee('awcc:package-expiration-reminders')
            ->assertSee('awcc:sim-inactivity-warnings')
            ->assertDontSee('action="'.url('/manage/automation/run').'"', false)
            ->assertDontSee('action="'.url('/manage/automation/sim-package-demo').'"', false)
            ->assertDontSee('Run Automation Demo')
            ->assertDontSee('Run Lifecycle Simulation')
            ->assertDontSee('University Demo');
    }

    public function test_automation_center_has_no_manual_execution_routes(): void
    {
        $this->assertNotNull(Route::getRoutes()->getByName('manage.automation.index'));
        $this->assertNull(Route::getRoutes()->getByName('manage.automation.run'));
        $this->assertNull(Route::getRoutes()->getByName('manage.automation.sim-package-demo'));

        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $this->actingAs($admin)->post('/manage/automation/run')->assertNotFound();
        $this->post('/manage/automation/sim-package-demo')->assertNotFound();
    }

    public function test_guests_employees_and_customers_cannot_access_automation_center(): void
    {
        $this->get(route('manage.automation.index'))->assertRedirect(route('login'));

        foreach (['Employee', 'Customer'] as $role) {
            $user = User::factory()->create(['role' => $role, 'status' => 'Active']);
            $this->actingAs($user)->get(route('manage.automation.index'))->assertForbidden();
        }
    }

    public function test_page_displays_read_only_production_billing_and_queue_statistics(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        Billing::factory()->create([
            'amount' => 1250.50,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDay(),
        ]);

        $before = Billing::query()->firstOrFail()->getRawOriginal();

        $this->actingAs($admin)
            ->get(route('manage.automation.index'))
            ->assertOk()
            ->assertViewHas('productionStatistics', fn (array $statistics): bool => $statistics['total'] === 1
                && $statistics['overdue'] === 1
                && $statistics['overdue_amount'] === 1250.5)
            ->assertViewHas('queueHealth', fn (array $health): bool => $health['connection'] === 'sync'
                && $health['pending'] === 0
                && $health['failed'] === 0)
            ->assertSee('1,250.50 AFN');

        $this->assertSame($before, Billing::query()->firstOrFail()->getRawOriginal());
    }
}
