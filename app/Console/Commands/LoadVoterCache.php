<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class LoadVoterCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:load-voters {--chunk=1000}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    // public function handle()
    // {

    //     try {
    //         Redis::ping();
    //         $this->info('Redis connection successful');
    //     } catch (\Exception $e) {
    //         $this->error('Redis connection failed: ' . $e->getMessage());
    //         return;
    //     }

    //     $chunkSize = (int) $this->option('chunk');
    //     $this->info("Starting warming cache with chunk size {$chunkSize}");

    //     DB::table('voter_registrations')
    //         ->whereNotNull('national_id')
    //         ->select('first_name', 'middle_name', 'last_name', 'photo_url', 'national_id', 'email', 'address', 'phone')
    //         ->orderBy('id')
    //         ->chunk($chunkSize, function ($voters) {
    //             foreach ($voters as $voter) {
    //                 $key = "voter:national_id:" . strval($voter->national_id);
    //                 $payload = json_encode($voter);

    //                 $ttl = (int) config('app.voter_cache_ttl', env('VOTER_CACHE_TTL', 0));
    //                 if ($ttl > 0) {
    //                     Redis::setex($key, $ttl, $payload);
    //                 } else {
    //                     Redis::set($key, $payload);
    //                 }

    //                 $this->info("Caching voter national_id: {$voter->national_id}");
    //             }
    //         });
    //     $this->info('Done warming voters cache.');
    // }

    public function handle()
    {
        try {
            Redis::ping();
            $this->info('✅ Redis connection successful');
        } catch (\Exception $e) {
            $this->error('❌ Redis connection failed: ' . $e->getMessage());
            return;
        }
        Redis::flushall();
        // $this->info('🧹 Previous Redis cache cleared successfully.');

        $chunkSize = (int) $this->option('chunk');
        $this->info("Starting cache warming (chunk: {$chunkSize})");

        DB::table('voter_registrations')
            ->whereNotNull('national_id')
            ->orderBy('id')
            ->chunk($chunkSize, function ($voters) {
                foreach ($voters as $voter) {
                    $nationalId = (string) $voter->national_id;
                    $cacheKey = "voter:national_id:{$nationalId}";
                    // ✅ Unified payload
                    $payload = json_encode([
                        'id' => $voter->id,
                        'first_name' => $voter->first_name,
                        'middle_name' => $voter->middle_name,
                        'last_name' => $voter->last_name,
                        'email' => $voter->email,
                        'phone' => $voter->phone,
                        'national_id' => $voter->national_id,
                        'address' => $voter->address,
                        'uuid' => $voter->uuid,
                    ]);

                    // ✅ Store main cache
                    $ttl = (int) config('app.voter_cache_ttl', env('VOTER_CACHE_TTL', 0));
                    if ($ttl > 0) {
                        Redis::setex($cacheKey, $ttl, $payload);
                    } else {
                        Redis::set($cacheKey, $payload);
                    }

                    // ✅ Create searchable prefix indexes (store same payload)
                    $this->indexPrefixes('first_name', $voter->first_name, $payload);
                    $this->indexPrefixes('last_name', $voter->last_name, $payload);

                    if (!empty($voter->email)) {
                        $this->indexPrefixes('email', $voter->email, $payload);
                    }
                    if (!empty($voter->phone)) {
                        $this->indexPrefixes('phone', $voter->phone, $payload);
                    }

                    $this->line("Cached voter: {$nationalId}");
                }
            });

        $this->info('✅ Done warming voter cache and building search indexes.');
    }

    /**
     * Create prefix-based secondary indexes storing full payloads.
     */
    private function indexPrefixes(string $field, ?string $value, string $payload): void
    {
        if (empty($value)) {
            return;
        }

        $value = strtolower($value);
        $prefixes = $this->generatePrefixes($value);

        foreach ($prefixes as $prefix) {
            // ✅ Store the same payload for each prefix
            Redis::sadd("voter:index:{$field}:{$prefix}", $payload);
        }
    }

    /**
     * Generate prefix array (for partial search)
     */
    private function generatePrefixes(string $value): array
    {
        $prefixes = [];
        $length = strlen($value);

        for ($i = 1; $i <= min($length, 5); $i++) {
            $prefixes[] = substr($value, 0, $i);
        }

        return $prefixes;
    }
}

// class LoadVoterCache extends Command
// {
//     /**
//      * The name and signature of the console command.
//      *
//      * @var string
//      */
//     protected $signature = 'cache:load-voters {--chunk=1000}';

//     /**
//      * The console command description.
//      *
//      * @var string
//      */
//     protected $description = 'Command description';

//     /**
//      * Execute the console command.
//      */
//     // public function handle()
//     // {

//     //     try {
//     //         Redis::ping();
//     //         $this->info('Redis connection successful');
//     //     } catch (\Exception $e) {
//     //         $this->error('Redis connection failed: ' . $e->getMessage());
//     //         return;
//     //     }

//     //     $chunkSize = (int) $this->option('chunk');
//     //     $this->info("Starting warming cache with chunk size {$chunkSize}");

//     //     DB::table('voter_registrations')
//     //         ->whereNotNull('national_id')
//     //         ->select('first_name', 'middle_name', 'last_name', 'photo_url', 'national_id', 'email', 'address', 'phone')
//     //         ->orderBy('id')
//     //         ->chunk($chunkSize, function ($voters) {
//     //             foreach ($voters as $voter) {
//     //                 $key = "voter:national_id:" . strval($voter->national_id);
//     //                 $payload = json_encode($voter);

//     //                 $ttl = (int) config('app.voter_cache_ttl', env('VOTER_CACHE_TTL', 0));
//     //                 if ($ttl > 0) {
//     //                     Redis::setex($key, $ttl, $payload);
//     //                 } else {
//     //                     Redis::set($key, $payload);
//     //                 }

//     //                 $this->info("Caching voter national_id: {$voter->national_id}");
//     //             }
//     //         });
//     //     $this->info('Done warming voters cache.');
//     // }

//     public function handle()
//     {
//         try {
//             Redis::ping();
//             $this->info('Redis connection successful');
//         } catch (\Exception $e) {
//             $this->error('Redis connection failed: ' . $e->getMessage());
//             return;
//         }

//         $chunkSize = (int) $this->option('chunk');
//         $this->info("Starting cache warming (chunk: {$chunkSize})");

//         DB::table('voter_registrations')
//             ->whereNotNull('national_id')
//             ->select('id', 'first_name', 'last_name', 'email', 'phone', 'national_id','address') // Only selected fields
//             ->orderBy('id')
//             ->chunk($chunkSize, function ($voters) {
//                 foreach ($voters as $voter) {
//                     $nationalId = (string) $voter->national_id;
//                     $cacheKey = "voter:national_id:{$nationalId}";

//                     $payload = json_encode([
//                         'id' => $voter->id,
//                         'first_name' => $voter->first_name,
//                         'last_name' => $voter->last_name,
//                         'uuid' => $voter->uuid,
//                         'email' => $voter->email,
//                         'phone' => $voter->phone,
//                         'national_id' => $voter->national_id,
//                         'address'=>$voter->address
//                     ]);

//                     $ttl = (int) config('app.voter_cache_ttl', env('VOTER_CACHE_TTL', 0));
//                     if ($ttl > 0) {

//                         Redis::setex($cacheKey, $ttl, $payload);
//                     } else {
//                         Redis::set($cacheKey, $payload);
//                     }
//                     // Create search indexes (sets of national IDs)
//                     $this->indexPrefixes('first_name', $voter->first_name, $nationalId);
//                     $this->indexPrefixes('last_name', $voter->last_name, $nationalId);

//                     if (!empty($voter->email)) {
//                         $this->indexPrefixes('email', $voter->email, $nationalId);
//                     }
//                     if (!empty($voter->phone)) {
//                         $this->indexPrefixes('phone', $voter->phone, $nationalId);
//                     }

//                     $this->line("Cached voter {$nationalId}");
//                 }
//             });

//         $this->info('Done warming voters cache and search indexes.');
//     }

//     /**
//      * Create prefix-based secondary indexes
//      */
//     private function indexPrefixes(string $field, string $value, string $nationalId): void
//     {
//         $value = strtolower($value);
//         $prefixes = $this->generatePrefixes($value);

//         foreach ($prefixes as $prefix) {
//             Redis::sadd("voter:index:{$field}:{$prefix}", $nationalId);
//         }
//     }

//     /**
//      * Generate prefixes (for partial search)
//      */
//     private function generatePrefixes(string $value): array
//     {
//         $prefixes = [];
//         $length = strlen($value);

//         for ($i = 1; $i <= min($length, 5); $i++) {
//             $prefixes[] = substr($value, 0, $i);
//         }

//         return $prefixes;
//     }
// }


