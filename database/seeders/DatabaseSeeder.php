<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AllowedDomain;
use App\Models\Enquiry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default admin user
        User::create([
            'name' => 'Rohit Dev',
            'email' => 'rohitdevofficial@gmail.com',
            'password' => Hash::make('rohit@123'),
        ]);

        // Seed allowed domains
        $domains = [
            ['domain' => 'localhost', 'is_active' => true, 'description' => 'Local development'],
            ['domain' => '127.0.0.1', 'is_active' => true, 'description' => 'Local development IP'],
            ['domain' => 'localhost:3000', 'is_active' => true, 'description' => 'Local development with port'],
        ];

        foreach ($domains as $domain) {
            AllowedDomain::create($domain);
        }

        // Create sample enquiries for testing
        $sampleEnquiries = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '1234567890',
                'ip_address' => '192.168.1.1',
                'page' => 'https://example.com/contact',
                'website_url' => 'https://example.com',
                'additional_fields' => json_encode(['service' => 'Web Development', 'message' => 'Need a website']),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'phone' => '9876543210',
                'ip_address' => '192.168.1.2',
                'page' => 'https://testsite.com/contact',
                'website_url' => 'https://testsite.com',
                'additional_fields' => json_encode(['center' => 'New York', 'message' => 'Interested in services']),
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob@example.com',
                'phone' => '5551234567',
                'ip_address' => '192.168.1.3',
                'page' => 'https://anothersite.com/enquiry',
                'website_url' => 'https://anothersite.com',
                'additional_fields' => json_encode(['service' => 'SEO', 'budget' => '$5000']),
            ],
        ];

        foreach ($sampleEnquiries as $enquiry) {
            Enquiry::create($enquiry);
        }
    }
}
