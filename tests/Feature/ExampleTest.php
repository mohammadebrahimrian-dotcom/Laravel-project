<?php

namespace Tests\Feature;

use App\Jobs\NotifyAdminsOfOverdueBilling;
use App\Jobs\SendBillingDueNotification;
use App\Models\Billing;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Feature;
use App\Models\Service;
use App\Models\Simcard;
use App\Models\User;
use App\Notifications\BillingDueNotification;
use App\Notifications\OverdueBillingAdminNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_page_is_available(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_management_profile_photo_is_private_and_owned_by_the_authenticated_user(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $photo = UploadedFile::fake()->image('admin-photo.jpg', 320, 320)->size(500);

        $this->actingAs($admin)
            ->post(route('manage.profile.photo.update'), ['photo' => $photo])
            ->assertSessionHasNoErrors();

        $path = $admin->fresh()->profile_photo_path;

        $this->assertNotNull($path);
        Storage::disk('local')->assertExists($path);

        $this->get(route('manage.profile.photo'))
            ->assertOk()
            ->assertHeader('x-content-type-options', 'nosniff');

        $this->post(route('logout'));
        $this->get(route('manage.profile.photo'))->assertRedirect(route('login'));
    }

    public function test_management_profile_photo_validation_and_removal(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $invalid = UploadedFile::fake()->create('avatar.svg', 20, 'image/svg+xml');

        $this->actingAs($admin)
            ->post(route('manage.profile.photo.update'), ['photo' => $invalid])
            ->assertSessionHasErrors('photo');

        $photo = UploadedFile::fake()->image('admin-photo.webp', 256, 256);
        $this->post(route('manage.profile.photo.update'), ['photo' => $photo])
            ->assertSessionHasNoErrors();

        $path = $admin->fresh()->profile_photo_path;
        $this->delete(route('manage.profile.photo.destroy'))->assertSessionHasNoErrors();

        $this->assertNull($admin->fresh()->profile_photo_path);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_customer_cannot_access_management_profile_photo_routes(): void
    {
        $customer = User::factory()->create(['role' => 'Customer', 'status' => 'Active']);

        $this->actingAs($customer)
            ->get(route('manage.profile.photo'))
            ->assertForbidden();

        $this->post(route('manage.profile.photo.update'), [])
            ->assertForbidden();

        $this->delete(route('manage.profile.photo.destroy'))
            ->assertForbidden();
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
                ->assertSee('class="mobile-menu-toggle"', false)
                ->assertSee('aria-controls="public-navigation"', false)
                ->assertSee('aria-expanded="false"', false)
                ->assertSee('src="'.asset('js/public-navigation.js').'"', false)
                ->assertDontSee('admin-sidebar')
                ->assertDontSee('admin-topbar')
                ->assertDontSee('.html');
        }
    }

    public function test_public_navigation_preserves_authenticated_role_actions(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);

        $this->actingAs($admin)
            ->get('/index')
            ->assertOk()
            ->assertSee('href="'.route('manage.dashboard').'"', false)
            ->assertSee('action="'.route('logout').'"', false)
            ->assertDontSee('href="'.route('login').'"', false)
            ->assertDontSee('href="'.route('register').'"', false);

        $customer = User::factory()->create(['role' => 'Customer', 'status' => 'Active']);

        $this->actingAs($customer)
            ->get('/index')
            ->assertOk()
            ->assertDontSee('href="'.route('manage.dashboard').'"', false)
            ->assertSee('action="'.route('logout').'"', false);
    }

    public function test_public_customers_page_displays_only_masked_customer_data(): void
    {
        $customer = Customer::factory()->create();

        $this->get('/customers')
            ->assertOk()
            ->assertSee('CUST-001')
            ->assertSee($customer->maskedName())
            ->assertSee($customer->maskedPhone())
            ->assertDontSee($customer->name)
            ->assertDontSee($customer->phone)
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
        $customer = $user->customer;
        $response->assertRedirect('/index');
        $this->assertAuthenticatedAs($user);
        $this->assertSame('Customer', $user->role);
        $this->assertTrue(Hash::check('a-strong-password', $user->password));
        $this->assertNotNull($customer);
        $this->assertTrue($customer->user->is($user));
        $this->assertSame($user->name, $customer->name);
        $this->assertSame($user->email, $customer->email);
        $this->assertSame($user->phone, $customer->phone);
        $this->assertSame($user->id, $customer->user_id);
    }

    public function test_registration_requires_phone_for_customer_profile_creation(): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Amina Example',
                'email' => 'amina-no-phone@example.test',
                'password' => 'a-strong-password',
                'password_confirmation' => 'a-strong-password',
            ])
            ->assertSessionHasErrors('phone');

        $this->assertDatabaseMissing('users', ['email' => 'amina-no-phone@example.test']);
        $this->assertDatabaseMissing('customers', ['email' => 'amina-no-phone@example.test']);
    }

    public function test_user_and_customer_have_inverse_one_to_one_relationships(): void
    {
        $user = User::factory()->create();
        $customer = $user->customer()->create([
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
        ]);
        $unlinkedUser = User::factory()->create();

        $this->assertTrue($user->customer->is($customer));
        $this->assertTrue($customer->user->is($user));
        $this->assertNull($unlinkedUser->customer);
    }

    public function test_customer_has_only_its_own_simcards(): void
    {
        $customer = Customer::factory()->create();
        $otherCustomer = Customer::factory()->create();
        $simcards = Simcard::factory()->count(2)->for($customer)->create();
        $otherSimcard = Simcard::factory()->for($otherCustomer)->create();

        $this->assertEqualsCanonicalizing(
            $simcards->modelKeys(),
            $customer->simcards()->pluck('id')->all(),
        );
        foreach ($simcards as $simcard) {
            $this->assertTrue($simcard->customer->is($customer));
        }
        $this->assertFalse($customer->simcards->contains('id', $otherSimcard->id));
        $this->assertTrue($otherSimcard->customer->is($otherCustomer));
    }

    public function test_customer_has_only_its_own_billings(): void
    {
        $customer = Customer::factory()->create();
        $otherCustomer = Customer::factory()->create();
        $billings = Billing::factory()->count(2)->for($customer)->create();
        $otherBilling = Billing::factory()->for($otherCustomer)->create();

        $this->assertEqualsCanonicalizing(
            $billings->modelKeys(),
            $customer->billings()->pluck('id')->all(),
        );
        foreach ($billings as $billing) {
            $this->assertTrue($billing->customer->is($customer));
        }
        $this->assertFalse($customer->billings->contains('id', $otherBilling->id));
        $this->assertTrue($otherBilling->customer->is($otherCustomer));
    }

    public function test_customer_and_service_many_to_many_relationships_include_pivot_timestamps(): void
    {
        $customer = Customer::factory()->create();
        $otherCustomer = Customer::factory()->create();
        $service = Service::factory()->create();
        $otherService = Service::factory()->create();

        $customer->services()->attach([$service->id, $otherService->id]);
        $otherCustomer->services()->attach($service->id);

        $this->assertEqualsCanonicalizing(
            [$service->id, $otherService->id],
            $customer->services()->pluck('services.id')->all(),
        );
        $this->assertEqualsCanonicalizing(
            [$customer->id, $otherCustomer->id],
            $service->customers()->pluck('customers.id')->all(),
        );
        $this->assertSame(
            [$customer->id],
            $otherService->customers()->pluck('customers.id')->all(),
        );
        $this->assertNotNull($customer->services()->first()->pivot->created_at);
        $this->assertNotNull($customer->services()->first()->pivot->updated_at);
    }

    public function test_database_prevents_duplicate_customer_service_pivot_pairs(): void
    {
        $customer = Customer::factory()->create();
        $service = Service::factory()->create();
        $customer->services()->attach($service->id);

        $this->expectException(QueryException::class);
        $customer->services()->attach($service->id);
    }

    public function test_deleting_user_preserves_customer_and_nulls_user_id(): void
    {
        $user = User::factory()->create();
        $customer = $user->customer()->create([
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
        ]);

        $user->delete();

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'user_id' => null,
        ]);
    }

    public function test_deleting_customer_nulls_child_foreign_keys_and_removes_pivot_rows(): void
    {
        $customer = Customer::factory()->create();
        $simcards = Simcard::factory()->count(2)->for($customer)->create();
        $billings = Billing::factory()->count(2)->for($customer)->create();
        $services = Service::factory()->count(2)->create();
        $customer->services()->attach($services->modelKeys());

        $customer->delete();

        foreach ($simcards as $simcard) {
            $this->assertDatabaseHas('simcards', [
                'id' => $simcard->id,
                'customer_id' => null,
            ]);
        }
        foreach ($billings as $billing) {
            $this->assertDatabaseHas('billings', [
                'id' => $billing->id,
                'customer_id' => null,
            ]);
        }
        $this->assertDatabaseMissing('customer_service', ['customer_id' => $customer->id]);
    }

    public function test_deleting_service_removes_its_customer_pivot_rows(): void
    {
        $customer = Customer::factory()->create();
        $service = Service::factory()->create();
        $customer->services()->attach($service->id);

        $service->delete();

        $this->assertDatabaseMissing('customer_service', [
            'customer_id' => $customer->id,
            'service_id' => $service->id,
        ]);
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

    public function test_active_employee_can_access_management_dashboard(): void
    {
        $employee = User::factory()->create([
            'role' => 'Employee',
            'status' => 'Active',
        ]);

        $this->actingAs($employee)
            ->get(route('manage.dashboard'))
            ->assertOk()
            ->assertDontSee('Admin Panel');
    }

    public function test_admin_panel_sidebar_link_is_admin_only_and_uses_the_admin_panel_route(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $employee = User::factory()->create(['role' => 'Employee', 'status' => 'Active']);

        $this->actingAs($admin)
            ->get(route('manage.dashboard'))
            ->assertOk()
            ->assertSee('href="'.route('manage.admin-panel').'"', false)
            ->assertSee('Admin Panel');

        $this->actingAs($employee)
            ->get(route('manage.dashboard'))
            ->assertOk()
            ->assertDontSee('Admin Panel');
    }

    public function test_admin_panel_route_shows_existing_user_management_and_is_admin_only(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $employee = User::factory()->create(['role' => 'Employee', 'status' => 'Active']);
        $customer = User::factory()->create(['role' => 'Customer', 'status' => 'Active']);

        $this->actingAs($admin)
            ->get(route('manage.admin-panel'))
            ->assertOk()
            ->assertSee(route('users.index'))
            ->assertSee('User Management')
            ->assertSee('Package Management')
            ->assertSee('Currency Management')
            ->assertSee('System Settings')
            ->assertSee('Activity Logs')
            ->assertSee('Planned');

        $this->actingAs($employee)
            ->get(route('manage.admin-panel'))
            ->assertForbidden();

        $this->actingAs($customer)
            ->get(route('manage.admin-panel'))
            ->assertForbidden();
    }

    public function test_employee_cannot_manage_users_but_admin_can(): void
    {
        $employee = User::factory()->create([
            'role' => 'Employee',
            'status' => 'Active',
        ]);
        $admin = User::factory()->create([
            'role' => 'Admin',
            'status' => 'Active',
        ]);

        $this->actingAs($employee)
            ->get(route('users.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk();
    }

    public function test_inactive_authenticated_user_is_logged_out_of_management(): void
    {
        $admin = User::factory()->create([
            'role' => 'Admin',
            'status' => 'Active',
        ]);

        $this->actingAs($admin);
        $admin->update(['status' => 'Inactive']);

        $this->get(route('manage.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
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
            ->assertSee('href="'.route('manage.reports').'"', false)
            ->assertSee('Billing reports')
            ->assertSee(route('features.index'));
        $this->get(route('manage.reports'))
            ->assertOk()
            ->assertSee('Customer One')
            ->assertSee($customer->phone)
            ->assertSee('Billing Report')
            ->assertSee('Total Billed Amount:')
            ->assertSee('Download PDF')
            ->assertSee(route('manage.reports.export', 'pdf'), false);
        $csvResponse = $this->actingAs($admin)->get(route('manage.reports.export', 'csv'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertHeader('content-disposition');
        $this->assertStringContainsString('.csv', $csvResponse->headers->get('content-disposition'));
        $pdfResponse = $this->actingAs($admin)
            ->get(route('manage.reports.export', 'pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
        $disposition = $pdfResponse->headers->get('content-disposition');
        $this->assertStringStartsWith('attachment;', $disposition);
        $this->assertStringContainsString('AWCC-Management-Report-'.today()->toDateString().'.pdf', $disposition);
        $xlsxResponse = $this->actingAs($admin)->get(route('manage.reports.export', 'xlsx'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->assertHeader('content-disposition')
            ->assertSee('PK', false);
        $this->assertStringContainsString('.xlsx', $xlsxResponse->headers->get('content-disposition'));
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

        config(['services.awcc.billing_email_reminders' => true]);
        Notification::fake();
        (new SendBillingDueNotification($bill->id))->handle();
        $this->assertNotNull($bill->fresh()->notified_at);
        Notification::assertSentOnDemand(BillingDueNotification::class);

    }

    public function test_billing_exports_apply_date_filters_and_include_consistent_totals(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $startDate = today()->subDays(2)->toDateString();
        $endDate = today()->toDateString();
        $paidBill = Billing::create([
            'customer_name' => '=1+1 & <Safe>',
            'amount' => 125.50,
            'status' => Billing::STATUS_PAID,
            'due_date' => today()->addDays(10),
        ]);
        $pendingBill = Billing::create([
            'customer_name' => 'Pending In Range',
            'amount' => 20,
            'status' => Billing::STATUS_PENDING,
            'due_date' => today()->subDay(),
        ]);
        $overdueBill = Billing::create([
            'customer_name' => 'Overdue In Range',
            'amount' => 15,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => $endDate,
        ]);
        $outsideBill = Billing::create([
            'customer_name' => 'Outside Range',
            'amount' => 900,
            'status' => Billing::STATUS_PAID,
            'due_date' => $startDate,
        ]);
        $noDueDateBill = Billing::create([
            'customer_name' => 'No Due Date',
            'amount' => 800,
            'status' => Billing::STATUS_PAID,
            'due_date' => null,
        ]);
        $paidBill->forceFill(['created_at' => $startDate.' 12:30:00'])->save();
        $pendingBill->forceFill(['created_at' => today()->subDay()->toDateString().' 08:00:00'])->save();
        $overdueBill->forceFill(['created_at' => $endDate.' 23:59:59'])->save();
        $outsideBill->forceFill(['created_at' => today()->addDay()->toDateString().' 12:00:00'])->save();
        $noDueDateBill->forceFill(['created_at' => today()->subDays(3)->toDateString().' 12:00:00'])->save();
        $query = ['start_date' => $startDate, 'end_date' => $endDate];

        $csvResponse = $this->actingAs($admin)
            ->get(route('manage.reports.export', ['format' => 'csv', ...$query]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $csv = $csvResponse->streamedContent();
        $this->assertStringContainsString("'=1+1 & <Safe>", $csv);
        $this->assertStringContainsString('"Total bills",3', $csv);
        $this->assertStringContainsString('"Paid bills",1', $csv);
        $this->assertStringContainsString('"Pending bills",1', $csv);
        $this->assertStringContainsString('"Overdue bills",1', $csv);
        $this->assertStringContainsString('"Total billed amount (AFN)",160.50', $csv);
        $this->assertStringContainsString('"Paid amount (AFN)",125.50', $csv);
        $this->assertStringContainsString('"Pending amount (AFN)",20.00', $csv);
        $this->assertStringContainsString('"Overdue amount (AFN)",15.00', $csv);
        $this->assertStringContainsString('"Total collected revenue (AFN)",125.50', $csv);
        $this->assertStringContainsString('"Outstanding balance (AFN)",35.00', $csv);
        $this->assertStringNotContainsString('Outside Range', $csv);
        $this->assertStringNotContainsString('No Due Date', $csv);

        $pdfResponse = $this->get(route('manage.reports.export', ['format' => 'pdf', ...$query]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());

        $xlsxResponse = $this->get(route('manage.reports.export', ['format' => 'xlsx', ...$query]))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->assertHeader('content-disposition');
        $this->assertStringContainsString('.xlsx', $xlsxResponse->headers->get('content-disposition'));
        $temporaryFile = tempnam(sys_get_temp_dir(), 'awcc-report-xlsx-');
        $this->assertNotFalse($temporaryFile);
        try {
            file_put_contents($temporaryFile, $xlsxResponse->getContent());
            $archive = new \ZipArchive;
            $this->assertSame(true, $archive->open($temporaryFile));
            foreach ([
                '[Content_Types].xml',
                '_rels/.rels',
                'xl/workbook.xml',
                'xl/_rels/workbook.xml.rels',
                'xl/worksheets/sheet1.xml',
            ] as $part) {
                $partContents = $archive->getFromName($part);
                $this->assertIsString($partContents);
                $partDocument = new \DOMDocument;
                $this->assertTrue(
                    $partDocument->loadXML($partContents, LIBXML_NONET),
                    "The XLSX part {$part} must contain valid XML.",
                );
            }
            $worksheet = $archive->getFromName('xl/worksheets/sheet1.xml');
            $archive->close();
        } finally {
            unlink($temporaryFile);
        }

        $this->assertIsString($worksheet);
        $document = new \DOMDocument;
        $this->assertTrue($document->loadXML($worksheet, LIBXML_NONET));
        $xpath = new \DOMXPath($document);
        $xpath->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $headers = [];
        foreach ($xpath->query('/x:worksheet/x:sheetData/x:row[1]/x:c') as $cell) {
            $headers[] = $cell->getElementsByTagNameNS(
                'http://schemas.openxmlformats.org/spreadsheetml/2006/main',
                't',
            )->item(0)->textContent;
        }
        $this->assertSame([
            'Bill / Invoice ID',
            'Customer',
            'Customer Phone',
            'Bill Amount (AFN)',
            'Bill Date',
            'Due Date',
            'Payment Status',
        ], $headers);

        $customerCell = $xpath->query('//x:c[@r="B4"]')->item(0);
        $this->assertInstanceOf(\DOMElement::class, $customerCell);
        $this->assertSame('inlineStr', $customerCell->getAttribute('t'));
        $this->assertSame(
            '=1+1 & <Safe>',
            $customerCell->getElementsByTagNameNS(
                'http://schemas.openxmlformats.org/spreadsheetml/2006/main',
                't',
            )->item(0)->textContent,
        );
        $amountCell = $xpath->query('//x:c[@r="D4"]')->item(0);
        $this->assertInstanceOf(\DOMElement::class, $amountCell);
        $this->assertSame('', $amountCell->getAttribute('t'));
        $this->assertSame(
            '125.5',
            $amountCell->getElementsByTagNameNS(
                'http://schemas.openxmlformats.org/spreadsheetml/2006/main',
                'v',
            )->item(0)->textContent,
        );
        $this->assertSame('3', $xpath->query('//x:c[@r="B7"]/x:v')->item(0)->textContent);
        $this->assertSame('125.5', $xpath->query('//x:c[@r="B10"]/x:v')->item(0)->textContent);
        $this->assertStringNotContainsString('Outside Range', $worksheet);
    }

    public function test_billing_export_status_and_combined_filters_are_validated(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $startDate = today()->subDay()->toDateString();
        $endDate = today()->toDateString();
        $actualCustomer = Customer::create([
            'name' => 'Actual Filtered Customer',
            'phone' => '0700333444',
            'email' => 'actual-filtered@example.test',
        ]);
        $paid = Billing::create([
            'customer_id' => $actualCustomer->id,
            'customer_name' => 'Stored snapshot',
            'amount' => 42.75,
            'status' => Billing::STATUS_PAID,
            'due_date' => $startDate,
        ]);
        $pending = Billing::create([
            'customer_name' => 'Filtered Pending',
            'amount' => 31,
            'status' => Billing::STATUS_PENDING,
            'due_date' => $startDate,
        ]);
        $otherDate = Billing::create([
            'customer_name' => 'Other Date',
            'amount' => 100,
            'status' => Billing::STATUS_PAID,
            'due_date' => today()->subDays(3)->toDateString(),
        ]);
        $paid->forceFill(['created_at' => $startDate.' 00:01:00'])->save();
        $pending->forceFill(['created_at' => $endDate.' 12:00:00'])->save();
        $otherDate->forceFill(['created_at' => today()->subDays(3)->toDateString().' 12:00:00'])->save();

        $response = $this->actingAs($admin)
            ->get(route('manage.reports.export', [
                'format' => 'csv',
                'start_date' => $startDate,
                'end_date' => $endDate,
                'customer' => 'Actual Filtered',
                'status' => Billing::STATUS_PAID,
            ]))
            ->assertOk();
        $csv = $response->streamedContent();
        $this->assertStringContainsString('Actual Filtered Customer', $csv);
        $this->assertStringContainsString('0700333444', $csv);
        $this->assertStringNotContainsString('Stored snapshot', $csv);
        $this->assertStringNotContainsString('Filtered Pending', $csv);
        $this->assertStringNotContainsString('Other Date', $csv);
        $this->assertStringContainsString('"Total bills",1', $csv);
        $this->assertStringContainsString('"Paid amount (AFN)",42.75', $csv);
        $this->assertStringContainsString('Start Date: '.$startDate, $csv);
        $this->assertStringContainsString('Payment Status: Paid', $csv);
        $this->assertStringContainsString('Customer: Actual Filtered', $csv);

        $this->from(route('manage.reports'))
            ->get(route('manage.reports.export', [
                'format' => 'csv',
                'start_date' => today()->addDay()->toDateString(),
                'end_date' => today()->toDateString(),
            ]))
            ->assertSessionHasErrors('end_date');

        $this->from(route('manage.reports'))
            ->get(route('manage.reports.export', [
                'format' => 'csv',
                'status' => 'Invalid',
            ]))
            ->assertSessionHasErrors('status');
    }

    public function test_server_pdf_download_and_browser_print_report_support_unicode(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $customer = Customer::create([
            'name' => 'پښتو دري مشتری',
            'phone' => '0700222333',
            'email' => 'unicode@example.test',
        ]);
        Billing::create([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'amount' => 12,
            'status' => Billing::STATUS_PENDING,
        ]);

        $report = $this->actingAs($admin)
            ->get(route('manage.reports'))
            ->assertOk()
            ->assertSee('Print Report / Save as PDF')
            ->assertSee('css/reports.css')
            ->assertSee('dir="auto"', false)
            ->assertSee('پښتو دري مشتری');
        $this->assertStringContainsString('data-print-report', $report->getContent());
        $styles = file_get_contents(public_path('css/reports.css'));
        $this->assertIsString($styles);
        $this->assertStringContainsString('Noto Naskh Arabic', $styles);
        $this->assertStringContainsString('@media print', $styles);

        $pdfResponse = $this->get(route('manage.reports.export', 'pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }

    public function test_direct_pashto_and_dari_pdf_exports_use_the_rtl_renderer(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $customer = Customer::create([
            'name' => 'پښتو او دري پېرودونکی',
            'phone' => '0700111222',
            'email' => 'rtl-pdf@example.test',
        ]);
        Billing::create([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'amount' => 1250.75,
            'status' => Billing::STATUS_PAID,
            'due_date' => today(),
        ]);

        foreach (['ps', 'fa'] as $locale) {
            $response = $this->actingAs($admin)
                ->withSession(['locale' => $locale])
                ->get(route('manage.reports.export', 'pdf'))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf')
                ->assertHeader('content-disposition');

            $content = $response->getContent();
            $this->assertStringStartsWith('%PDF-', $content);
            $this->assertStringContainsString("/Lang ({$locale})", $content);
            $this->assertStringContainsString('/Direction /R2L', $content);
            $this->assertStringEndsWith('%%EOF', trim($content));
        }
    }

    public function test_empty_report_has_a_clear_state(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)
            ->get(route('manage.reports'))
            ->assertOk()
            ->assertSee('No billing records match these filters.')
            ->assertSee('Total bills')
            ->assertSee('0.00 AFN');
    }

    public function test_reports_are_available_to_management_roles_but_not_customers_or_guests(): void
    {
        $this->get(route('manage.reports'))->assertRedirect(route('login'));
        $this->get(route('manage.reports.export', 'csv'))->assertRedirect(route('login'));
        $this->get(route('manage.reports.export', 'pdf'))->assertRedirect(route('login'));

        $customer = User::factory()->create(['role' => 'Customer']);
        $this->actingAs($customer)
            ->get(route('manage.reports'))
            ->assertForbidden();
        $this->get(route('manage.reports.export', 'csv'))->assertForbidden();
        $this->get(route('manage.reports.export', 'pdf'))->assertForbidden();

        $employee = User::factory()->create(['role' => 'Employee']);
        $this->actingAs($employee)->get(route('manage.reports'))->assertOk();
        $this->get(route('manage.reports.export', 'csv'))->assertOk();
        $employeePdf = $this->get(route('manage.reports.export', 'pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $employeePdf->getContent());

        $admin = User::factory()->create(['role' => 'Admin']);
        $this->actingAs($admin)->get(route('manage.reports'))->assertOk();
        $this->get(route('manage.reports.export', 'xlsx'))->assertOk();
        $adminPdf = $this->get(route('manage.reports.export', 'pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $adminPdf->getContent());
    }

    public function test_pdf_export_uses_live_report_data_for_summary_and_recent_bills(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $customer = Customer::create([
            'name' => 'PDF Report Customer',
            'phone' => '0700999888',
            'email' => 'pdf-report@example.test',
        ]);
        Simcard::create([
            'customer_id' => $customer->id,
            'number' => '0700999888',
            'type' => 'Prepaid',
            'status' => 'Active',
        ]);
        Service::create([
            'name' => 'PDF Report Service',
            'description' => 'PDF report test service',
            'price' => 10,
        ]);
        $paidBill = Billing::create([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'amount' => 125.50,
            'status' => Billing::STATUS_PAID,
            'due_date' => today()->addDays(10),
        ]);
        $overdueBill = Billing::create([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'amount' => 25.25,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDay(),
        ]);

        $pdfBuilder = \Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $pdfBuilder->shouldReceive('setOption')
            ->once()
            ->with('isRemoteEnabled', false)
            ->andReturnSelf();
        $pdfBuilder->shouldReceive('setPaper')
            ->once()
            ->with('a4', 'portrait')
            ->andReturnSelf();
        $pdfBuilder->shouldReceive('download')
            ->once()
            ->with('AWCC-Management-Report-'.today()->toDateString().'.pdf')
            ->andReturn(response('%PDF-1.4 test', 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename=AWCC-Management-Report-'.today()->toDateString().'.pdf',
            ]));

        Pdf::shouldReceive('loadView')
            ->once()
            ->with('reports.pdf', \Mockery::on(function (array $data) use ($paidBill, $overdueBill): bool {
                if ($data['systemTotals'] !== [
                    'customers' => 1,
                    'simcards' => 1,
                    'services' => 1,
                ] || $data['summary']['total_bills'] !== 2
                    || $data['summary']['total_billed_amount'] !== '150.75'
                    || $data['summary']['paid_amount'] !== '125.50'
                    || $data['collectionRate'] !== 83.3
                    || $data['statusSummary'][0]['count'] !== 1
                    || $data['statusSummary'][2]['amount'] !== '25.25'
                    || ! $data['recentBills']->contains('id', $paidBill->id)
                    || ! $data['recentBills']->contains('id', $overdueBill->id)) {
                    return false;
                }

                $html = view('reports.pdf', $data)->render();

                return str_contains($html, 'PDF Report Customer')
                    && str_contains($html, '150.75 AFN')
                    && str_contains($html, '83.3%');
            }))
            ->andReturn($pdfBuilder);

        $response = $this->actingAs($admin)
            ->get(route('manage.reports.export', 'pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition');

        $this->assertStringStartsWith('%PDF-', $response->getContent());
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
        $this->assertFalse(
            Billing::query()
                ->where('status', Billing::STATUS_OVERDUE)
                ->where(function ($query): void {
                    $query->whereNull('due_date')
                        ->orWhereDate('due_date', '>=', today()->toDateString());
                })
                ->exists(),
        );
        $this->assertFalse(
            Billing::query()
                ->where('status', Billing::STATUS_PENDING)
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', today()->toDateString())
                ->exists(),
        );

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

    public function test_simcard_search_and_filters_are_applied(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $match = Simcard::factory()->create([
            'number' => '0700001101',
            'type' => 'Postpaid',
            'status' => 'Active',
        ]);
        Simcard::factory()->create([
            'number' => '0700001102',
            'type' => 'Prepaid',
            'status' => 'Active',
        ]);
        Simcard::factory()->create([
            'number' => '0700001103',
            'type' => 'Postpaid',
            'status' => 'Inactive',
        ]);

        $this->actingAs($admin)
            ->get(route('simcards.index', [
                'q' => '0700001101',
                'type' => 'Postpaid',
                'status' => 'Active',
            ]))
            ->assertOk()
            ->assertSee($match->number)
            ->assertViewHas('simcards', fn (LengthAwarePaginator $simcards): bool => $simcards->total() === 1
                && $simcards->getCollection()->modelKeys() === [$match->id]);
    }

    public function test_simcard_pagination_preserves_sorting_and_orders_results(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $simcards = collect(range(1, 12))->map(fn (int $number): Simcard => Simcard::factory()->create([
            'customer_id' => null,
            'number' => sprintf('070000%04d', $number),
            'type' => 'Prepaid',
            'status' => 'Active',
        ]));

        $response = $this->actingAs($admin)
            ->get(route('simcards.index', ['sort' => 'number', 'direction' => 'asc', 'page' => 2]))
            ->assertOk()
            ->assertViewHas('simcards', fn (LengthAwarePaginator $results): bool => $results->total() === 12
                && $results->count() === 2
                && $results->getCollection()->modelKeys() === $simcards->slice(10)->pluck('id')->all());

        $paginator = $response->viewData('simcards');
        parse_str((string) parse_url($paginator->url(2), PHP_URL_QUERY), $query);
        $this->assertSame('number', $query['sort']);
        $this->assertSame('asc', $query['direction']);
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
        $overdue = Billing::create([
            'customer_name' => 'Overdue Bill',
            'amount' => 75,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDay(),
        ]);
        $this->actingAs($admin)
            ->get(route('billing.index', ['status' => 'Paid', 'sort' => 'amount', 'direction' => 'asc']))
            ->assertOk()
            ->assertViewHas('bills', fn (LengthAwarePaginator $bills): bool => $bills->total() === 2
                && $bills->getCollection()->modelKeys() === [$paidLow->id, $paidHigh->id]
                && ! $bills->getCollection()->contains('id', $pending->id));

        $this->get(route('billing.index', ['status' => Billing::STATUS_OVERDUE]))
            ->assertOk()
            ->assertSee(Billing::STATUS_OVERDUE)
            ->assertViewHas('bills', fn (LengthAwarePaginator $bills): bool => $bills->total() === 1
                && $bills->getCollection()->modelKeys() === [$overdue->id]);
    }

    public function test_billing_due_date_filters_are_inclusive_with_each_bound_optional(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $from = today()->subDays(3)->toDateString();
        $to = today()->subDay()->toDateString();
        $before = Billing::factory()->create(['due_date' => today()->subDays(4)->toDateString()]);
        $onFrom = Billing::factory()->create(['due_date' => $from]);
        $between = Billing::factory()->create(['due_date' => today()->subDays(2)->toDateString()]);
        $onTo = Billing::factory()->create(['due_date' => $to]);
        $after = Billing::factory()->create(['due_date' => today()->toDateString()]);
        $withoutDate = Billing::factory()->create(['due_date' => null]);

        $this->actingAs($admin)
            ->get(route('billing.index', ['due_from' => $from, 'sort' => 'id', 'direction' => 'asc']))
            ->assertViewHas('bills', fn (LengthAwarePaginator $bills): bool => $bills->getCollection()->modelKeys()
                === [$onFrom->id, $between->id, $onTo->id, $after->id]);

        $this->get(route('billing.index', ['due_to' => $to, 'sort' => 'id', 'direction' => 'asc']))
            ->assertViewHas('bills', fn (LengthAwarePaginator $bills): bool => $bills->getCollection()->modelKeys()
                === [$before->id, $onFrom->id, $between->id, $onTo->id]);

        $this->get(route('billing.index', [
            'due_from' => $from,
            'due_to' => $to,
            'sort' => 'id',
            'direction' => 'asc',
        ]))
            ->assertViewHas('bills', fn (LengthAwarePaginator $bills): bool => $bills->getCollection()->modelKeys()
                === [$onFrom->id, $between->id, $onTo->id]);
    }

    public function test_billing_due_date_filter_rejects_reversed_range(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)
            ->from(route('billing.index'))
            ->get(route('billing.index', [
                'due_from' => today()->addDay()->toDateString(),
                'due_to' => today()->toDateString(),
            ]))
            ->assertSessionHasErrors('due_to');
    }

    public function test_billing_status_filter_combines_with_due_date_range(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $from = today()->subDays(2)->toDateString();
        $to = today()->toDateString();
        $paid = Billing::factory()->create([
            'status' => Billing::STATUS_PAID,
            'due_date' => today()->subDay()->toDateString(),
        ]);
        Billing::factory()->create([
            'status' => Billing::STATUS_PENDING,
            'due_date' => today()->subDay()->toDateString(),
        ]);
        Billing::factory()->create([
            'status' => Billing::STATUS_PAID,
            'due_date' => today()->subDays(3)->toDateString(),
        ]);

        $this->actingAs($admin)
            ->get(route('billing.index', [
                'status' => Billing::STATUS_PAID,
                'due_from' => $from,
                'due_to' => $to,
            ]))
            ->assertViewHas('bills', fn (LengthAwarePaginator $bills): bool => $bills->total() === 1
                && $bills->getCollection()->modelKeys() === [$paid->id]);
    }

    public function test_billing_pagination_preserves_due_date_filter_parameters(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $dueDate = today()->toDateString();
        foreach (range(1, 12) as $number) {
            Billing::factory()->create([
                'status' => Billing::STATUS_PENDING,
                'due_date' => $dueDate,
            ]);
        }

        $response = $this->actingAs($admin)
            ->get(route('billing.index', [
                'due_from' => $dueDate,
                'due_to' => $dueDate,
                'status' => Billing::STATUS_PENDING,
                'page' => 2,
            ]))
            ->assertViewHas('bills', fn (LengthAwarePaginator $bills): bool => $bills->total() === 12
                && $bills->count() === 2
                && $bills->currentPage() === 2);

        $paginator = $response->viewData('bills');
        parse_str((string) parse_url($paginator->url(2), PHP_URL_QUERY), $query);
        $this->assertSame($dueDate, $query['due_from']);
        $this->assertSame($dueDate, $query['due_to']);
        $this->assertSame(Billing::STATUS_PENDING, $query['status']);
    }

    public function test_overdue_status_command_updates_only_unpaid_bills_past_due(): void
    {
        $yesterday = today()->subDay()->toDateString();
        $today = today()->toDateString();
        $tomorrow = today()->addDay()->toDateString();

        $pastDue = Billing::create([
            'customer_name' => 'Past Due',
            'amount' => 100,
            'status' => Billing::STATUS_PENDING,
            'due_date' => $yesterday,
        ]);
        $dueToday = Billing::create([
            'customer_name' => 'Due Today',
            'amount' => 100,
            'status' => Billing::STATUS_PENDING,
            'due_date' => $today,
        ]);
        $dueTomorrow = Billing::create([
            'customer_name' => 'Due Tomorrow',
            'amount' => 100,
            'status' => Billing::STATUS_PENDING,
            'due_date' => $tomorrow,
        ]);
        $paidPastDue = Billing::create([
            'customer_name' => 'Paid Past Due',
            'amount' => 100,
            'status' => Billing::STATUS_PAID,
            'due_date' => $yesterday,
        ]);
        $noDueDate = Billing::create([
            'customer_name' => 'No Due Date',
            'amount' => 100,
            'status' => Billing::STATUS_PENDING,
            'due_date' => null,
        ]);
        $overdueToday = Billing::create([
            'customer_name' => 'Incorrectly Overdue Today',
            'amount' => 100,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => $today,
        ]);
        $overdueTomorrow = Billing::create([
            'customer_name' => 'Incorrectly Overdue Tomorrow',
            'amount' => 100,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => $tomorrow,
        ]);
        $overdueWithoutDate = Billing::create([
            'customer_name' => 'Incorrectly Overdue Without Date',
            'amount' => 100,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => null,
        ]);

        $this->artisan('awcc:billing-update-overdue-statuses')
            ->expectsOutputToContain('Updated 4 billing status(es).')
            ->assertExitCode(0);

        $this->assertSame(Billing::STATUS_OVERDUE, $pastDue->fresh()->status);
        $this->assertSame(Billing::STATUS_PENDING, $dueToday->fresh()->status);
        $this->assertSame(Billing::STATUS_PENDING, $dueTomorrow->fresh()->status);
        $this->assertSame(Billing::STATUS_PAID, $paidPastDue->fresh()->status);
        $this->assertSame(Billing::STATUS_PENDING, $noDueDate->fresh()->status);
        $this->assertSame(Billing::STATUS_PENDING, $overdueToday->fresh()->status);
        $this->assertSame(Billing::STATUS_PENDING, $overdueTomorrow->fresh()->status);
        $this->assertSame(Billing::STATUS_PENDING, $overdueWithoutDate->fresh()->status);

        $this->artisan('awcc:billing-update-overdue-statuses')
            ->expectsOutputToContain('Updated 0 billing status(es).')
            ->assertExitCode(0);
    }

    public function test_billing_status_is_normalized_from_due_date_without_overwriting_paid(): void
    {
        $pastDue = Billing::resolveStatus(Billing::STATUS_PENDING, today()->subDay()->toDateString());
        $futureDue = Billing::resolveStatus(Billing::STATUS_OVERDUE, today()->addDay()->toDateString());
        $noDueDate = Billing::resolveStatus(Billing::STATUS_OVERDUE, null);
        $dueToday = Billing::resolveStatus(Billing::STATUS_OVERDUE, today()->toDateString());
        $paid = Billing::resolveStatus(Billing::STATUS_PAID, today()->subDay()->toDateString());

        $this->assertSame(Billing::STATUS_OVERDUE, $pastDue);
        $this->assertSame(Billing::STATUS_PENDING, $futureDue);
        $this->assertSame(Billing::STATUS_PENDING, $noDueDate);
        $this->assertSame(Billing::STATUS_PENDING, $dueToday);
        $this->assertSame(Billing::STATUS_PAID, $paid);
    }

    public function test_billing_factory_keeps_unpaid_statuses_consistent_with_due_dates(): void
    {
        Billing::factory()->count(40)->create();

        $this->assertFalse(
            Billing::query()
                ->where('status', Billing::STATUS_OVERDUE)
                ->where(function ($query): void {
                    $query->whereNull('due_date')
                        ->orWhereDate('due_date', '>=', today()->toDateString());
                })
                ->exists(),
        );
        $this->assertFalse(
            Billing::query()
                ->where('status', Billing::STATUS_PENDING)
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', today()->toDateString())
                ->exists(),
        );
    }

    public function test_billing_controller_normalizes_unpaid_status_when_due_date_changes(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $customer = Customer::factory()->create();
        $bill = Billing::factory()->for($customer)->create([
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDay(),
        ]);

        $this->actingAs($admin)
            ->put(route('billing.update', $bill), [
                'customer_id' => $customer->id,
                'amount' => 100,
                'status' => Billing::STATUS_OVERDUE,
                'due_date' => today()->addDay()->toDateString(),
            ])
            ->assertRedirect(route('billing.index'));
        $this->assertSame(Billing::STATUS_PENDING, $bill->fresh()->status);
    }

    public function test_overdue_notification_command_defaults_to_dry_run_and_dispatches_only_unpaid_past_due_bills(): void
    {
        $pendingPastDue = Billing::factory()->create([
            'status' => Billing::STATUS_PENDING,
            'due_date' => today()->subDay(),
        ]);
        $overduePastDue = Billing::factory()->create([
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDays(2),
        ]);
        Billing::factory()->create([
            'status' => Billing::STATUS_PENDING,
            'due_date' => today(),
        ]);
        Billing::factory()->create([
            'status' => Billing::STATUS_PENDING,
            'due_date' => today()->addDay(),
        ]);
        Billing::factory()->create([
            'status' => Billing::STATUS_PAID,
            'due_date' => today()->subDay(),
        ]);
        Billing::factory()->create([
            'status' => Billing::STATUS_PENDING,
            'due_date' => null,
        ]);
        Queue::fake();

        $this->artisan('awcc:billing-overdue-notifications')
            ->expectsOutputToContain('Dry run: 2 overdue unpaid bill(s)')
            ->assertExitCode(0);
        Queue::assertNothingPushed();

        $this->artisan('awcc:billing-overdue-notifications', ['--dispatch' => true])
            ->assertExitCode(0);

        Queue::assertPushed(NotifyAdminsOfOverdueBilling::class, 2);
        $this->assertEqualsCanonicalizing(
            [$pendingPastDue->id, $overduePastDue->id],
            Queue::pushed(NotifyAdminsOfOverdueBilling::class)->map(
                fn (NotifyAdminsOfOverdueBilling $job): int => $job->billingId,
            )->all(),
        );
    }

    public function test_overdue_admin_notifications_are_persistent_admin_only_and_deduplicated_per_day(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $otherAdmin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $inactiveAdmin = User::factory()->create(['role' => 'Admin', 'status' => 'Inactive']);
        $employee = User::factory()->create(['role' => 'Employee', 'status' => 'Active']);
        $bill = Billing::factory()->create([
            'customer_name' => 'Overdue Test Customer',
            'status' => Billing::STATUS_PENDING,
            'due_date' => today()->subDay(),
        ]);
        Mail::fake();

        $job = new NotifyAdminsOfOverdueBilling($bill->id, today()->toDateString());
        $job->handle();
        $job->handle();

        $this->assertDatabaseCount('billing_reminder_cycles', 1);
        $this->assertDatabaseCount('notifications', 2);
        $this->assertSame(1, $admin->notifications()->count());
        $this->assertSame(1, $otherAdmin->notifications()->count());
        $this->assertSame(0, $inactiveAdmin->notifications()->count());
        $this->assertSame(0, $employee->notifications()->count());

        $notification = $admin->notifications()->firstOrFail();
        $this->assertSame(OverdueBillingAdminNotification::class, $notification->type);
        $this->assertSame($bill->id, $notification->data['billing_id']);
        $this->assertSame(today()->toDateString(), $notification->data['reminder_date']);
        Mail::assertNothingOutgoing();

        $this->travelTo(now()->addDay());
        (new NotifyAdminsOfOverdueBilling($bill->id, today()->toDateString()))->handle();

        $this->assertDatabaseCount('billing_reminder_cycles', 2);
        $this->assertDatabaseCount('notifications', 4);
        Mail::assertNothingOutgoing();
    }

    public function test_overdue_admin_job_rechecks_paid_and_due_dates_before_notifying(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $paidBill = Billing::factory()->create([
            'status' => Billing::STATUS_PAID,
            'due_date' => today()->subDay(),
        ]);
        $dueToday = Billing::factory()->create([
            'status' => Billing::STATUS_PENDING,
            'due_date' => today(),
        ]);

        (new NotifyAdminsOfOverdueBilling($paidBill->id, today()->toDateString()))->handle();
        (new NotifyAdminsOfOverdueBilling($dueToday->id, today()->toDateString()))->handle();

        $this->assertSame(0, $admin->notifications()->count());
        $this->assertDatabaseCount('billing_reminder_cycles', 0);
    }

    public function test_paid_billing_status_cannot_be_changed_during_edit(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $customer = Customer::factory()->create();
        $bill = Billing::create([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'amount' => 100,
            'status' => Billing::STATUS_PAID,
            'due_date' => today()->subDay(),
        ]);

        $this->actingAs($admin)
            ->put(route('billing.update', $bill), [
                'customer_id' => $customer->id,
                'amount' => 100,
                'status' => Billing::STATUS_PENDING,
                'due_date' => today()->addDay()->toDateString(),
            ])
            ->assertRedirect(route('billing.index'));

        $this->assertSame(Billing::STATUS_PAID, $bill->fresh()->status);
    }

    public function test_billing_rejects_unknown_status_values(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $customer = Customer::factory()->create();

        $this->actingAs($admin)
            ->from(route('billing.create'))
            ->post(route('billing.store'), [
                'customer_id' => $customer->id,
                'amount' => 100,
                'status' => 'Unrecognized',
                'due_date' => today()->toDateString(),
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_dashboard_displays_bill_totals_status_counts_revenue_and_chart_data(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        Simcard::factory()->create(['status' => 'Active']);
        Simcard::factory()->create(['status' => 'Inactive']);
        Billing::create(['customer_name' => 'Paid', 'amount' => 100, 'status' => Billing::STATUS_PAID]);
        Billing::create(['customer_name' => 'Pending', 'amount' => 200, 'status' => Billing::STATUS_PENDING]);
        Billing::create([
            'customer_name' => 'Overdue',
            'amount' => 300,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDay(),
        ]);

        $this->actingAs($admin)
            ->get(route('manage.dashboard'))
            ->assertOk()
            ->assertSee('Overdue Bills')
            ->assertViewHas('statistics', fn (array $statistics): bool => $statistics['total_bills'] === 3
                && $statistics['active_simcards'] === 1
                && $statistics['paid_bills'] === 1
                && $statistics['pending_bills'] === 1
                && $statistics['overdue_bills'] === 1
                && $statistics['revenue'] === 100.0)
            ->assertViewHas('chartData', fn (array $charts): bool => $charts['payment_collection_rate'] === [
                'total_billed_amount' => 600.0,
                'paid_amount' => 100.0,
                'percentage' => 16.7,
            ])
            ->assertViewHas('monthlyBills', fn ($monthlyBills): bool => $monthlyBills->count() === 12
                && $monthlyBills->sum('total') === 3);
    }

    public function test_dashboard_period_filter_limits_chart_series_and_rejects_unsupported_values(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)
            ->get(route('manage.dashboard', ['period' => 3]))
            ->assertOk()
            ->assertViewHas('periodMonths', 3)
            ->assertViewHas('chartData', fn (array $charts): bool => $charts['period_months'] === 3
                && count($charts['monthly_revenue']) === 3
                && count($charts['monthly_bills']) === 3
                && count($charts['customer_growth']) === 3);

        $this->get(route('manage.dashboard', ['period' => 99]))
            ->assertOk()
            ->assertViewHas('periodMonths', 12)
            ->assertViewHas('chartData', fn (array $charts): bool => $charts['period_months'] === 12
                && count($charts['monthly_revenue']) === 12);
    }

    public function test_empty_dashboard_and_chart_data_render_safely(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)
            ->get(route('manage.dashboard'))
            ->assertOk()
            ->assertSee('No billing records yet.')
            ->assertViewHas('statistics', fn (array $statistics): bool => $statistics['total_bills'] === 0
                && $statistics['paid_bills'] === 0
                && $statistics['pending_bills'] === 0
                && $statistics['overdue_bills'] === 0
                && $statistics['revenue'] === 0.0)
            ->assertViewHas('monthlyBills', fn ($monthlyBills): bool => $monthlyBills->count() === 12
                && $monthlyBills->sum('total') === 0)
            ->assertViewHas('chartData', fn (array $charts): bool => count($charts['monthly_revenue']) === 12
                && collect($charts['monthly_revenue'])->sum('value') === 0.0
                && collect($charts['billing_statuses'])->sum('value') === 0
                && collect($charts['monthly_bills'])->sum('value') === 0
                && collect($charts['customer_growth'])->sum('value') === 0
                && $charts['payment_collection_rate'] === [
                    'total_billed_amount' => 0.0,
                    'paid_amount' => 0.0,
                    'percentage' => null,
                ])
            ->assertSee('No paid bill amounts were recorded for bills created in this period.')
            ->assertSee('No positive bill value is available to calculate a collection rate.')
            ->assertSee('No billing records were created in this period.')
            ->assertSee('No new customer records were created in this period.')
            ->assertSee('data-dashboard-chart="monthly_revenue"', false)
            ->assertSee('data-dashboard-chart="billing_statuses"', false)
            ->assertSee('data-dashboard-chart="monthly_bills"', false)
            ->assertSee('data-dashboard-chart="customer_growth"', false)
            ->assertSee('js/dashboard-charts.js')
            ->assertSee('dashboard-welcome')
            ->assertSee('Paid bill amounts grouped by bill creation month; payment dates are not recorded.')
            ->assertSee('Total Revenue');
    }

    public function test_dashboard_chart_data_aggregates_real_records_by_month_and_status(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $olderMonth = now()->startOfMonth()->subMonths(3)->addDays(4);
        $recentMonth = now()->startOfMonth()->subMonths(1)->addDays(4);
        $customers = collect([
            [$olderMonth, 'Older Customer'],
            [$recentMonth, 'Recent Customer One'],
            [$recentMonth, 'Recent Customer Two'],
        ])->map(function (array $record): Customer {
            $customer = Customer::factory()->create(['name' => $record[1]]);
            $customer->forceFill(['created_at' => $record[0]])->save();

            return $customer;
        });

        foreach ([
            [$customers[0], 120.50, Billing::STATUS_PAID, $olderMonth],
            [$customers[1], 40.25, Billing::STATUS_PAID, $recentMonth],
            [$customers[1], 30.00, Billing::STATUS_PENDING, $recentMonth],
            [$customers[2], 50.00, Billing::STATUS_OVERDUE, $recentMonth],
        ] as [$customer, $amount, $status, $createdAt]) {
            $bill = Billing::create([
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'amount' => $amount,
                'status' => $status,
            ]);
            $bill->forceFill(['created_at' => $createdAt])->save();
        }

        $historicalBill = Billing::create([
            'customer_id' => $customers[0]->id,
            'customer_name' => $customers[0]->name,
            'amount' => 100,
            'status' => Billing::STATUS_OVERDUE,
        ]);
        $historicalBill->forceFill(['created_at' => now()->subMonths(15)])->save();

        $this->actingAs($admin)
            ->get(route('manage.dashboard'))
            ->assertOk()
            ->assertSee('Monthly Revenue')
            ->assertSee('Billing Status')
            ->assertSee('Monthly Bills')
            ->assertSee('Customer Growth')
            ->assertSee('Payment Collection Rate')
            ->assertSee('Last 12 months')
            ->assertSee('data-dashboard-chart="payment_collection_rate"', false)
            ->assertSee('Quick Actions')
            ->assertSee('Open Reports')
            ->assertSee('Recent Bills')
            ->assertSee('window.awccDashboardChartData', false)
            ->assertSee('data-chart-loading', false)
            ->assertSee('js/dashboard-charts.js')
            ->assertViewHas('chartData', function (array $charts) use ($olderMonth, $recentMonth): bool {
                $monthValue = static function ($series, $month): ?float {
                    $point = collect($series)->firstWhere('key', $month->format('Y-m'));

                    return $point === null ? null : (float) $point['value'];
                };
                $statuses = collect($charts['billing_statuses'])->keyBy('label');

                return count($charts['monthly_revenue']) === 12
                    && $monthValue($charts['monthly_revenue'], $olderMonth) === 120.5
                    && $monthValue($charts['monthly_revenue'], $recentMonth) === 40.25
                    && $monthValue($charts['monthly_revenue'], now()->startOfMonth()->subMonths(2)) === 0.0
                    && $monthValue($charts['monthly_bills'], $olderMonth) === 1.0
                    && $monthValue($charts['monthly_bills'], $recentMonth) === 3.0
                    && $monthValue($charts['monthly_bills'], now()->startOfMonth()->subMonths(2)) === 0.0
                    && $monthValue($charts['customer_growth'], $olderMonth) === 1.0
                    && $monthValue($charts['customer_growth'], $recentMonth) === 2.0
                    && $monthValue($charts['customer_growth'], now()->startOfMonth()->subMonths(2)) === 0.0
                    && $statuses[Billing::STATUS_PAID]['value'] === 2
                    && $statuses[Billing::STATUS_PAID]['percentage'] === 40.0
                    && $statuses[Billing::STATUS_PENDING]['value'] === 1
                    && $statuses[Billing::STATUS_PENDING]['percentage'] === 20.0
                    && $statuses[Billing::STATUS_OVERDUE]['value'] === 2
                    && $statuses[Billing::STATUS_OVERDUE]['percentage'] === 40.0
                    && $charts['payment_collection_rate']['total_billed_amount'] === 340.75
                    && $charts['payment_collection_rate']['paid_amount'] === 160.75
                    && $charts['payment_collection_rate']['percentage'] === 47.2
                    && $charts['period_start'] === now()->startOfMonth()->subMonths(11)->toDateString()
                    && $charts['period_end'] === now()->toDateString();
            });
    }

    public function test_overdue_bills_can_be_edited_without_losing_their_status(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $customer = Customer::factory()->create();
        $bill = Billing::create([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'amount' => 100,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDay(),
        ]);

        $this->actingAs($admin)
            ->get(route('billing.edit', $bill))
            ->assertOk()
            ->assertSee('value="Overdue" selected', false);

        $this->put(route('billing.update', $bill), [
            'customer_id' => $customer->id,
            'amount' => 100,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDay()->toDateString(),
        ])->assertRedirect(route('billing.index'));

        $this->assertSame(Billing::STATUS_OVERDUE, $bill->fresh()->status);
    }

    public function test_overdue_bills_remain_eligible_for_reminders_without_duplicate_notifications(): void
    {
        config(['services.awcc.billing_email_reminders' => true]);
        $customer = Customer::factory()->create();
        $bill = Billing::create([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'amount' => 100,
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDay(),
        ]);
        Notification::fake();

        (new SendBillingDueNotification($bill->id))->handle();
        (new SendBillingDueNotification($bill->id))->handle();

        $this->assertNotNull($bill->fresh()->notified_at);
        Notification::assertSentOnDemandTimes(BillingDueNotification::class, 1);
    }

    public function test_existing_billing_email_reminders_are_disabled_without_explicit_opt_in(): void
    {
        config(['services.awcc.billing_email_reminders' => false]);
        $customer = Customer::factory()->create();
        $bill = Billing::factory()->for($customer)->create([
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDay(),
        ]);
        Notification::fake();

        (new SendBillingDueNotification($bill->id))->handle();

        $this->assertNull($bill->fresh()->notified_at);
        Notification::assertNothingSent();
    }

    public function test_dashboard_displays_overdue_notifications_only_to_admins(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $employee = User::factory()->create(['role' => 'Employee']);
        $bill = Billing::factory()->create([
            'customer_name' => 'Overdue Dashboard Customer',
            'status' => Billing::STATUS_OVERDUE,
            'due_date' => today()->subDay(),
        ]);
        $admin->notify(new OverdueBillingAdminNotification($bill, today()->toDateString()));

        $this->actingAs($admin)
            ->get(route('manage.dashboard'))
            ->assertOk()
            ->assertSee('Overdue Bill Notifications')
            ->assertSee('Overdue Dashboard Customer')
            ->assertSee('Reminder '.today()->toDateString());

        $this->actingAs($employee)
            ->get(route('manage.dashboard'))
            ->assertOk()
            ->assertDontSee('Overdue bill notifications');
    }

    public function test_scheduler_registers_daily_overdue_admin_notifications(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('awcc:notify-overdue-admins')
            ->assertExitCode(0);
    }
}
