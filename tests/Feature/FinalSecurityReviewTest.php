<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinalSecurityReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_active_roles_can_open_the_shared_profile_page(): void
    {
        foreach (['Admin', 'Employee', 'Customer'] as $role) {
            $user = User::factory()->create(['role' => $role, 'status' => 'Active']);

            $this->actingAs($user)
                ->get(route('profile.show'))
                ->assertOk()
                ->assertSee($user->email);
        }
    }

    public function test_customer_can_update_profile_and_password_with_linked_data_kept_in_sync(): void
    {
        $user = User::factory()->create([
            'role' => 'Customer',
            'status' => 'Active',
            'password' => Hash::make('old-password-123'),
        ]);
        $customer = Customer::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Updated Customer',
            'email' => 'updated-customer@example.test',
            'phone' => '0700555666',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Customer',
            'email' => 'updated-customer@example.test',
            'phone' => '0700555666',
        ]);
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Updated Customer',
            'email' => 'updated-customer@example.test',
            'phone' => '0700555666',
        ]);

        $this->patch(route('profile.password.update'), [
            'current_password' => 'old-password-123',
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('new-password-456', $user->fresh()->password));
    }

    public function test_customer_can_upload_a_private_profile_photo(): void
    {
        Storage::fake('local');
        $customer = User::factory()->create(['role' => 'Customer', 'status' => 'Active']);

        $this->actingAs($customer)->post(route('profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('profile.png', 256, 256),
        ])->assertRedirect();

        $path = $customer->fresh()->profile_photo_path;
        $this->assertNotNull($path);
        Storage::disk('local')->assertExists($path);
        $this->get(route('profile.photo'))->assertOk()->assertHeader('x-content-type-options', 'nosniff');
    }

    public function test_public_customer_directory_masks_names_phone_numbers_and_internal_ids(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'Sensitive Customer',
            'phone' => '0798765432',
        ]);

        $this->get('/customers')
            ->assertOk()
            ->assertSee('CUST-001')
            ->assertSee($customer->maskedName())
            ->assertSee('0798••••32')
            ->assertDontSee('Sensitive Customer')
            ->assertDontSee('0798765432');
    }

    public function test_public_sim_directory_does_not_expose_full_demo_numbers_or_person_names(): void
    {
        $this->get('/simcards')
            ->assertOk()
            ->assertSee('0700••••56')
            ->assertDontSee('0700123456')
            ->assertDontSee('احمد خان');
    }

    public function test_customer_creation_rejects_duplicate_email_and_phone(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        Customer::factory()->create([
            'email' => 'existing@example.test',
            'phone' => '0700111222',
        ]);

        $this->actingAs($admin)->post(route('customers.store'), [
            'name' => 'Duplicate Email',
            'email' => 'existing@example.test',
            'phone' => '0700999000',
        ])->assertSessionHasErrors('email');

        $this->post(route('customers.store'), [
            'name' => 'Duplicate Phone',
            'email' => 'unique@example.test',
            'phone' => '0700111222',
        ])->assertSessionHasErrors('phone');

        $this->assertDatabaseMissing('customers', ['name' => 'Duplicate Email']);
        $this->assertDatabaseMissing('customers', ['name' => 'Duplicate Phone']);
    }

    public function test_existing_duplicate_customer_can_still_update_unrelated_fields(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $first = Customer::factory()->create([
            'email' => 'legacy-duplicate@example.test',
            'phone' => '0700222333',
        ]);
        Customer::factory()->create([
            'email' => 'legacy-duplicate@example.test',
            'phone' => '0700222333',
        ]);

        $this->actingAs($admin)->put(route('customers.update', $first), [
            'name' => 'Updated Legacy Customer',
            'email' => $first->email,
            'phone' => $first->phone,
        ])->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', [
            'id' => $first->id,
            'name' => 'Updated Legacy Customer',
        ]);
    }

    public function test_inactivating_or_deleting_a_user_removes_database_sessions(): void
    {
        config(['session.driver' => 'database']);
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $inactiveTarget = User::factory()->create(['role' => 'Employee', 'status' => 'Active']);
        $deletedTarget = User::factory()->create(['role' => 'Customer', 'status' => 'Active']);

        foreach ([['target-inactive-session', $inactiveTarget->id], ['target-deleted-session', $deletedTarget->id]] as [$id, $userId]) {
            DB::table('sessions')->insert([
                'id' => $id,
                'user_id' => $userId,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Audit test',
                'payload' => '',
                'last_activity' => now()->timestamp,
            ]);
        }

        $this->actingAs($admin)->put(route('users.update', $inactiveTarget), [
            'name' => $inactiveTarget->name,
            'email' => $inactiveTarget->email,
            'phone' => $inactiveTarget->phone,
            'role' => $inactiveTarget->role,
            'status' => 'Inactive',
        ])->assertRedirect(route('users.index'));

        $this->delete(route('users.destroy', $deletedTarget))
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('sessions', ['id' => 'target-inactive-session']);
        $this->assertDatabaseMissing('sessions', ['id' => 'target-deleted-session']);
        $this->assertDatabaseMissing('users', ['id' => $deletedTarget->id]);
    }

    public function test_customer_profiles_can_only_link_to_customer_role_accounts(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $employee = User::factory()->create(['role' => 'Employee', 'status' => 'Active']);
        $customerUser = User::factory()->create(['role' => 'Customer', 'status' => 'Active']);

        $this->actingAs($admin)
            ->get(route('customers.create'))
            ->assertOk()
            ->assertSee('<option value="'.$customerUser->id.'"', false)
            ->assertDontSee('<option value="'.$admin->id.'"', false)
            ->assertDontSee('<option value="'.$employee->id.'"', false);

        $this->post(route('customers.store'), [
            'name' => 'Invalid Link',
            'phone' => '0700000001',
            'email' => 'invalid-link@example.test',
            'user_id' => $employee->id,
        ])->assertSessionHasErrors('user_id');

        $this->assertDatabaseMissing('customers', ['email' => 'invalid-link@example.test']);
    }

    public function test_registration_logs_customer_in_and_redirects_to_public_home(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Submission Customer',
            'email' => 'submission@example.test',
            'phone' => '0700000002',
            'password' => 'strong-password-123',
            'password_confirmation' => 'strong-password-123',
        ])->assertRedirect('/index');

        $user = User::where('email', 'submission@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('Customer', $user->role);
    }
}
