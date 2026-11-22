<?php

namespace Database\Seeders;

use App\Models\Billing;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Feature;
use App\Models\Service;
use App\Models\Simcard;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $minimumRecordsPerEntity = 15;

        $read = static function (string $file): array {
            $path = storage_path("app/json/{$file}.json");
            if (! is_file($path)) {
                return [];
            }

            $records = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
            if (! is_array($records) || ! array_is_list($records)) {
                throw new \RuntimeException("Invalid legacy data in {$file}.json.");
            }

            return $records;
        };

        foreach ($read('users') as $record) {
            $user = User::firstOrCreate(
                ['email' => strtolower(trim($record['email']))],
                [
                    'name' => $record['name'],
                    'phone' => $record['phone'] ?? null,
                    'role' => $record['role'] ?? 'Customer',
                    'status' => $record['status'] ?? 'Active',
                    'password' => Hash::make(Str::random(64)),
                ],
            );
            if (! $user->wasRecentlyCreated && $user->status !== ($record['status'] ?? 'Active')) {
                $user->update(['status' => $record['status'] ?? 'Active']);
            }
        }

        foreach ($read('customers') as $record) {
            $userId = User::where('email', $record['email'])
                ->whereDoesntHave('customer')
                ->value('id');
            Customer::firstOrCreate(
                ['id' => $record['id']],
                [
                    'name' => $record['name'],
                    'phone' => $record['phone'],
                    'email' => $record['email'],
                    'user_id' => $userId,
                ],
            );
        }

        $customersToCreate = max(0, 100 - Customer::count());
        if ($customersToCreate > 0) {
            Customer::factory()->count($customersToCreate)->create();
        }

        $usersToCreate = max(0, $minimumRecordsPerEntity - User::count());
        if ($usersToCreate > 0) {
            $generatedUsers = User::factory()
                ->count($usersToCreate)
                ->create(['password' => Hash::make(Str::random(64))]);

            foreach ($generatedUsers as $user) {
                Customer::factory()->for($user)->create([
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                ]);
            }
        }

        foreach ($read('simcards') as $record) {
            $customerId = Customer::where('phone', $record['number'])->value('id');
            Simcard::firstOrCreate(
                ['id' => $record['id']],
                [
                    'customer_id' => $customerId,
                    'number' => $record['number'],
                    'type' => $record['type'],
                    'status' => $record['status'],
                ],
            );
        }

        $customers = Customer::query()->get();
        $simcardsToCreate = max(0, $minimumRecordsPerEntity - Simcard::count());
        for ($index = 0; $index < $simcardsToCreate; $index++) {
            Simcard::factory()->for($customers->random())->create();
        }

        foreach ($read('services') as $record) {
            Service::firstOrCreate(
                ['id' => $record['id']],
                [
                    'name' => $record['name'],
                    'description' => $record['description'],
                    'price' => $record['price'],
                    'status' => $record['status'],
                ],
            );
        }

        $servicesToCreate = max(0, $minimumRecordsPerEntity - Service::count());
        if ($servicesToCreate > 0) {
            Service::factory()->count($servicesToCreate)->create();
        }

        foreach ($read('billings') as $record) {
            $customer = Customer::where('name', $record['customer'])->first();
            $dueDate = $record['due_date'] ?? null;
            Billing::firstOrCreate(
                ['id' => $record['id']],
                [
                    'customer_id' => $customer?->id,
                    'customer_name' => $record['customer'],
                    'amount' => $record['amount'],
                    'status' => Billing::resolveStatus($record['status'], $dueDate),
                    'due_date' => $dueDate,
                ],
            );
        }

        $billingsToCreate = max(0, $minimumRecordsPerEntity - Billing::count());
        $billingStatuses = [
            Billing::STATUS_PENDING,
            Billing::STATUS_PAID,
            Billing::STATUS_OVERDUE,
        ];
        for ($index = 0; $index < $billingsToCreate; $index++) {
            $customer = $customers->random();
            $requestedStatus = $billingStatuses[$index % count($billingStatuses)];
            $dueDate = fake()->dateTimeBetween('-30 days', '+30 days')->format('Y-m-d');
            Billing::factory()->for($customer)->create([
                'customer_name' => $customer->name,
                'status' => Billing::resolveStatus($requestedStatus, $dueDate),
                'due_date' => $dueDate,
            ]);
        }

        foreach ($read('contact_messages') as $record) {
            ContactMessage::firstOrCreate(
                ['id' => $record['id']],
                [
                    'name' => $record['name'],
                    'email' => $record['email'],
                    'subject' => $record['subject'],
                    'message' => $record['message'],
                    'status' => $record['status'],
                ],
            );
        }

        $messagesToCreate = max(0, $minimumRecordsPerEntity - ContactMessage::count());
        if ($messagesToCreate > 0) {
            ContactMessage::factory()->count($messagesToCreate)->create();
        }

        foreach ($read('features') as $record) {
            Feature::firstOrCreate(
                ['id' => $record['id']],
                [
                    'title' => $record['title'],
                    'description' => $record['description'],
                    'icon' => $record['icon'] ?? null,
                    'points' => $record['points'],
                ],
            );
        }

        $featuresToCreate = max(0, $minimumRecordsPerEntity - Feature::count());
        if ($featuresToCreate > 0) {
            Feature::factory()->count($featuresToCreate)->create();
        }
    }
}
