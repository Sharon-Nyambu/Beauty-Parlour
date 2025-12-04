<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Test User (customer role by default if no role in UserFactory)
        User::factory()->create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create Customer Users and Customers
        $customerUsers = User::factory(5)->create(); // Create 5 customer users
        $customers = $customerUsers->map(function ($user) {
            return \App\Models\Customer::factory()->create([
                'user_id' => $user->id,
            ]);
        });

        // Create Staff Users and Staff
        $staffUsers = User::factory(3)->create(['role' => 'staff']); // Create 3 staff users
        $staff = $staffUsers->map(function ($user) {
            return \App\Models\Staff::factory()->create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email, // Using user's email as it's passed to staff
                'position' => fake()->jobTitle(),
                'phone' => fake()->phoneNumber(),
            ]);
        });
        
        // Create Service Categories
        $categories = \App\Models\ServiceCategory::factory(5)->create();

        // Create Services
        $services = $categories->flatMap(function ($category) use ($staff) {
            return \App\Models\Service::factory(rand(2, 4))->create([
                'category_id' => $category->id,
            ])->each(function ($service) use ($staff) {
                // Attach a random number of staff to each service
                $service->staff()->attach(
                    $staff->random(rand(1, 3))->pluck('id')->mapWithKeys(function ($staffId) {
                        return [$staffId => ['role' => 'provider']]; // Default role
                    })
                );
            });
        });

        // Create a single unique appointment for testing
        if ($customers->isNotEmpty() && $staff->isNotEmpty() && $services->isNotEmpty()) {
            \App\Models\Appointment::factory()->create([
                'customer_id' => $customers->first()->id,
                'staff_id' => $staff->first()->id,
                'service_id' => $services->first()->id,
                'appointment_date' => now()->addDays(5)->format('Y-m-d'), // 5 days from now
                'start_time' => '10:00:00',
                'end_time' => '11:00:00',
                'status' => 'confirmed',
                'notes' => 'Test appointment for unique constraint',
            ]);
        }
    }
}
