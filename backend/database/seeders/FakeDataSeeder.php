<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Campaign;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;

class FakeDataSeeder extends Seeder
{
    public function run()
    {
        // Get existing users
        $users = User::all();
        
        if ($users->count() < 2) {
            $this->command->error('Not enough users. Run RolePermissionSeeder first.');
            return;
        }

        // Create 5 campaigns
        $campaigns = [];
        $campaignNames = [
            'Spring Sale 2024',
            'Product Launch Campaign',
            'Email Marketing Drive',
            'Social Media Outreach',
            'Partner Referral Program'
        ];

        foreach ($campaignNames as $index => $name) {
            $campaign = Campaign::create([
                'name' => $name,
                'description' => 'This is a sample campaign for ' . $name,
                'status' => ['active', 'paused', 'completed'][array_rand(['active', 'paused', 'completed'])],
                'start_date' => now()->subDays(rand(10, 60)),
                'end_date' => now()->addDays(rand(10, 90)),
                'created_by' => $users->first()->id,
            ]);
            
            // Assign 2-3 random users to each campaign
            $randomUsers = $users->random(rand(2, min(3, $users->count())));
            $campaign->users()->attach($randomUsers->pluck('id'));
            
            $campaigns[] = $campaign;
        }

        // Create 25 leads
        $leadStatuses = ['new', 'contacted', 'qualified', 'proposal', 'won', 'lost'];
        $firstNames = ['John', 'Jane', 'Michael', 'Sarah', 'David', 'Emily', 'Robert', 'Lisa', 'James', 'Maria'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez'];
        $companies = ['Tech Corp', 'Digital Solutions', 'Innovation Labs', 'Global Systems', 'Smart Business', 'Future Tech', 'Prime Industries', 'Elite Services', 'Apex Group', 'Summit Enterprises'];

        for ($i = 0; $i < 25; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $company = $companies[array_rand($companies)];
            
            Lead::create([
                'name' => $firstName . ' ' . $lastName,
                'email' => strtolower($firstName . '.' . $lastName . rand(1, 999) . '@example.com'),
                'phone' => '+1-' . rand(200, 999) . '-' . rand(200, 999) . '-' . rand(1000, 9999),
                'company' => $company,
                'status' => $leadStatuses[array_rand($leadStatuses)],
                'notes' => 'Sample lead generated for testing purposes.',
                'source' => ['website', 'referral', 'social', 'api', 'direct'][array_rand(['website', 'referral', 'social', 'api', 'direct'])],
                'campaign_id' => rand(0, 1) ? $campaigns[array_rand($campaigns)]->id : null,
                'assigned_to' => rand(0, 1) ? $users->random()->id : null,
                'created_by' => $users->first()->id,
                'custom_fields' => json_encode([
                    'budget' => '$' . number_format(rand(5000, 100000), 0),
                    'timeline' => rand(1, 12) . ' months',
                    'interest_level' => ['low', 'medium', 'high'][array_rand(['low', 'medium', 'high'])]
                ])
            ]);
        }

        $this->command->info('Created ' . count($campaigns) . ' campaigns with user assignments');
        $this->command->info('Created 25 leads with various statuses');
    }
}
