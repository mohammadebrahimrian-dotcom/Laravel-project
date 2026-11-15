<?php

namespace Tests\Feature;

use App\Jobs\SendBillingDueNotification;
use App\Models\Billing;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Feature;
use App\Models\Service;
use App\Models\Simcard;
use App\Models\User;
use App\Notifications\BillingDueNotification;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_page_is_available(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_public_navigation_links_use_registered_routes(): void
    {
        $paths = ['/index', '/features', '/customers', '/simcards', '/billing', '/contact'];

        foreach (['/', ...$paths] as $page) {
            $response = $this->get($page)->assertOk();

            foreach ($paths as $path) {
                $response->assertSee('href="'.url($path).'"', false);
            }

            $response->assertSee('href="'.route('login').'"', false)
                ->assertSee('href="'.route('register').'"', false)
                ->assertSee('href="'.route('manage.login').'"', false)
                ->assertDontSee('.html');
        }
    }

    public function test_public_customers_page_displays_factory_created_customers(): void
    {
        $customer = Customer::factory()->create();

        $this->get('/customers')
            ->assertOk()
            ->assertSee((string) $customer->id)
            ->assertSee($customer->name)
            ->assertSee($customer->phone)
            ->assertDontSee($customer->email);
    }

    public function test_guest_is_redirected_from_management_and_customer_cannot_access_it(): void
    {
        $this->get(route('customers.index'))->assertRedirect(route('login'));

        $customer = User::factory()->create(['role' => 'Customer']);
        $this->actingAs($customer)->get(route('customers.index'))->assertForbidden();
    }

    public function test_registration_creates_customer_role_and_hashed_password(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Amina Example',
            'email' => 'amina@example.test',
            'phone' => '0700123456',
            'password' => 'a-strong-password',
            'password_confirmation' => 'a-strong-password',
        ]);

        $user = User::where('email', 'amina@example.test')->firstOrFail();
        $response->assertRedirect(route('login'));
        $this->assertSame('Customer', $user->role);
        $this->assertTrue(Hash::check('a-strong-password', $user->password));
    }

    public function test_active_admin_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'role' => 'Admin',
            'status' => 'Active',
            'password' => Hash::make('a-strong-password'),
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'a-strong-password',
        ])->assertRedirect(route('manage.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('manage.login'));
        $this->assertGuest();
    }

    public function test_inactive_users_cannot_log_in(): void
    {
        $user = User::factory()->create([
            'status' => 'Inactive',
            'password' => Hash::make('a-strong-password'),
        ]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'a-strong-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_create_customer_and_many_to_many_service_links(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $service = Service::create([
            'name' => 'Internet',
            'description' => 'Mobile data package',
            'price' => 80,
            'status' => 'Active',
        ]);

        $this->actingAs($admin)->post(route('customers.store'), [
            'name' => 'Customer One',
            'phone' => '0700000001',
            'email' => 'one@example.test',
            'service_ids' => [$service->id],
        ])->assertRedirect(route('customers.index'));

        $customer = Customer::where('email', 'one@example.test')->firstOrFail();
        $this->assertTrue($customer->services()->whereKey($service->id)->exists());
    }

    public function test_admin_dashboard_reports_and_billing_reminder_work(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $customer = Customer::create([
            'name' => 'Customer One',
            'phone' => '0700000001',
            'email' => 'one@example.test',
        ]);
        $bill = Billing::create([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'amount' => 100,
            'status' => 'Pending',
            'due_date' => today(),
        ]);

        $this->actingAs($admin)->get(route('manage.dashboard'))
            ->assertOk()
            ->assertSee('href="#reports"', false)
            ->assertSee('Reports')
            ->assertSee(route('features.index'));
        $this->actingAs($admin)->get(route('manage.reports.export', 'csv'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->actingAs($admin)->get(route('manage.reports.export', 'pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertSee('%PDF-1.4', false);
        $xlsxResponse = $this->actingAs($admin)->get(route('manage.reports.export', 'xlsx'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->assertSee('PK', false);
        $temporaryFile = tempnam(sys_get_temp_dir(), 'awcc-test-xlsx-');
        $this->assertNotFalse($temporaryFile);
        try {
            file_put_contents($temporaryFile, $xlsxResponse->getContent());
            $archive = new \ZipArchive;
            $this->assertSame(true, $archive->open($temporaryFile));
            $this->assertNotFalse($archive->getFromName('xl/worksheets/sheet1.xml'));
            $archive->close();
        } finally {
            unlink($temporaryFile);
        }

        Notification::fake();
        (new SendBillingDueNotification($bill->id))->handle();
        $this->assertNotNull($bill->fresh()->notified_at);
        Notification::assertSentOnDemand(BillingDueNotification::class);

    }

    public function test_admin_can_render_management_pages_and_create_linked_billing_records(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $customer = Customer::create([
            'name' => 'Page Customer',
            'phone' => '0700111111',
            'email' => 'pages@example.test',
        ]);
        $simcard = Simcard::create([
            'customer_id' => $customer->id,
            'number' => '0700111111',
            'type' => 'Prepaid',
            'status' => 'Active',
        ]);
        $bill = Billing::create([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'amount' => 80,
            'status' => 'Pending',
        ]);
        $message = ContactMessage::create([
            'name' => 'Page Customer',
            'email' => 'pages@example.test',
            'subject' => 'Help',
            'message' => 'Need account help',
            'status' => 'New',
        ]);
        $feature = Feature::create([
            'title' => 'Page feature',
            'description' => 'Feature description',
            'points' => ['One point'],
        ]);
        $service = Service::create([
            'name' => 'Page service',
            'description' => 'Service description',
            'price' => 25,
            'status' => 'Active',
        ]);

        $pages = [
            route('customers.index'), route('customers.create'), route('customers.show', $customer),
            route('customers.edit', $customer), route('simcards.index'), route('simcards.create'),
            route('simcards.show', $simcard), route('simcards.edit', $simcard),
            route('billing.index'), route('billing.create'), route('billing.show', $bill),
            route('billing.edit', $bill), route('contact-messages.index'),
            route('contact-messages.create'), route('contact-messages.show', $message),
            route('contact-messages.edit', $message), route('features.index'),
            route('features.create'), route('features.show', $feature), route('features.edit', $feature),
            route('services.index'), route('services.create'), route('services.show', $service),
            route('services.edit', $service), route('users.index'), route('users.create'),
        ];

        $this->actingAs($admin);
        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }

        $this->post(route('billing.store'), [
            'customer_id' => $customer->id,
            'amount' => 49.5,
            'status' => 'Pending',
            'due_date' => today()->toDateString(),
        ])->assertRedirect(route('billing.index'));
        $this->assertDatabaseHas('billings', [
            'customer_id' => $customer->id,
            'customer_name' => 'Page Customer',
            'amount' => 49.5,
        ]);
    }

    public function test_database_seeder_imports_existing_awcc_json_records(): void
    {
        $this->seed(DatabaseSeeder::class);

        $customerCount = Customer::count();
        $this->assertGreaterThanOrEqual(100, $customerCount);
        $counts = [
            User::count(),
            Simcard::count(),
            Billing::count(),
            Service::count(),
            Feature::count(),
            ContactMessage::count(),
        ];
        foreach ($counts as $count) {
            $this->assertGreaterThanOrEqual(15, $count);
        }

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($customerCount, Customer::count());
        $this->assertSame($counts, [
            User::count(),
            Simcard::count(),
            Billing::count(),
            Service::count(),
            Feature::count(),
            ContactMessage::count(),
        ]);
    }

    public function test_search_sorting_and_pagination_are_applied_to_customer_table(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        foreach (range(1, 12) as $number) {
            Customer::create([
                'name' => "Customer {$number}",
                'phone' => sprintf('070000%04d', $number),
                'email' => "customer{$number}@example.test",
            ]);
        }
        Customer::create([
            'name' => 'Unique Search Match',
            'phone' => '0700999999',
            'email' => 'unique@example.test',
        ]);

        $this->actingAs($admin)
            ->get(route('customers.index', ['q' => 'Unique Search Match', 'sort' => 'name', 'direction' => 'asc']))
            ->assertOk()
            ->assertSee('Unique Search Match')
            ->assertDontSee('Customer 1')
            ->assertViewHas('customers', fn (LengthAwarePaginator $customers): bool => $customers->total() === 1);

        $this->get(route('customers.index'))
            ->assertViewHas('customers', fn (LengthAwarePaginator $customers): bool => $customers->total() === 13 && $customers->count() === 10);
    }

    public function test_billing_table_filters_by_status_and_sorts_by_amount(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $paidHigh = Billing::create([
            'customer_name' => 'Paid High',
            'amount' => 200,
            'status' => 'Paid',
        ]);
        $pending = Billing::create([
            'customer_name' => 'Pending Bill',
            'amount' => 50,
            'status' => 'Pending',
        ]);
        $paidLow = Billing::create([
            'customer_name' => 'Paid Low',
            'amount' => 100,
            'status' => 'Paid',
        ]);

        $this->actingAs($admin)
            ->get(route('billing.index', ['status' => 'Paid', 'sort' => 'amount', 'direction' => 'asc']))
            ->assertOk()
            ->assertViewHas('bills', fn (LengthAwarePaginator $bills): bool => $bills->total() === 2
                && $bills->getCollection()->modelKeys() === [$paidLow->id, $paidHigh->id]
                && ! $bills->getCollection()->contains('id', $pending->id));
    }
}
