<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Lead;
use App\Models\Campaign;

class FetchMortgageLeads extends Command
{
    protected $signature = 'leads:fetch-mortgage';
    protected $description = 'Fetches mortgage leads from the external API';

    public function handle()
    {
        $this->info('Fetching mortgage leads...');
        $apiUrl = env('MORTGAGE_API_URL');
        $apiKey = env('MORTGAGE_API_KEY');

        if (empty($apiUrl) || empty($apiKey)) {
            $this->error('MORTGAGE_API_URL and MORTGAGE_API_KEY must be set in .env');
            return 1;
        }

        $url = $apiUrl . '?api_key=' . $apiKey;

        try {
            // Use file_get_contents with SSL verification disabled for XAMPP compatibility
            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);

            $responseBody = file_get_contents($url, false, $context);

            if ($responseBody === false) {
                $this->error('Failed to fetch data from the API.');
                return 1;
            }

            $data = json_decode($responseBody, true);

            if (!$data || !isset($data['success']) || !$data['success']) {
                $this->error('API returned an unsuccessful or invalid response.');
                return 1;
            }

            $this->info('API returned ' . $data['total'] . ' leads. Processing...');

            // Temporarily relax SQL strict mode to avoid warnings-as-errors
            DB::statement("SET SESSION sql_mode=''");

            $campaign = Campaign::firstOrCreate(
                ['name' => 'Mortgage'],
                ['status' => 'active', 'description' => 'Mortgage Leads from API']
            );

            $count = 0;
            $skipped = 0;

            foreach ($data['leads'] as $leadData) {
                $email = $leadData['email'] ?? null;
                $phone = $leadData['phone_no'] ?? null;
                
                if (empty($email) && empty($phone)) {
                    $skipped++;
                    continue;
                }

                $existingQuery = Lead::where('campaign_id', $campaign->id);
                if (!empty($leadData['lead_id'])) {
                    $existingQuery->where('custom_fields->lead_id', $leadData['lead_id']);
                } else {
                    $existingQuery->where(function ($q) use ($email, $phone) {
                        if (!empty($email) && $email !== 'none@gmail.com') {
                            $q->where('email', $email);
                        }
                        if (!empty($phone)) {
                            $q->orWhere('phone', $phone);
                        }
                        if ((empty($email) || $email === 'none@gmail.com') && empty($phone)) {
                            $q->whereRaw('1 = 0');
                        }
                    });
                }
                $existing = $existingQuery->first();

                if (!$existing) {
                    $lead = new Lead([
                        'name' => trim(($leadData['firstname'] ?? '') . ' ' . ($leadData['lastname'] ?? '')),
                        'email' => $email,
                        'phone' => $leadData['phone_no'] ?? null,
                        'status' => 'new',
                        'campaign_id' => $campaign->id,
                        'source' => 'api',
                        'custom_fields' => $leadData,
                        'notes' => 'Imported via Mortgage API',
                    ]);

                    if (!empty($leadData['time'])) {
                        $parsedTime = \Carbon\Carbon::parse($leadData['time'], 'America/New_York')->setTimezone('UTC');
                        $lead->created_at = $parsedTime;
                        $lead->updated_at = $parsedTime;
                    }

                    $lead->save();
                    
                    $count++;
                } else {
                    $skipped++;
                }
            }

            $this->info("Done! Added {$count} new leads, skipped {$skipped} duplicates.");
            return 0;

        } catch (\Exception $e) {
            $this->error('Exception: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
            return 1;
        }
    }
}
