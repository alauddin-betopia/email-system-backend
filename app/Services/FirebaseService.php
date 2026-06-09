<?php

namespace App\Services;

use Kreait\Firebase\Factory;

class FirebaseService
{
    protected $database;

    // public function __construct()
    // {
    //     // Full path to credentials
    //     $serviceAccountPath = base_path(env('FIREBASE_CREDENTIALS'));

    //     $factory = (new Factory)
    //         ->withServiceAccount($serviceAccountPath)
    //         ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

    //     $this->database = $factory->createDatabase();
    // }

    public function __construct()
    {
        // 🔥 Hardcoded absolute path to your Firebase JSON key
        // Use base_path() only if your file is inside the Laravel project
        $serviceAccountPath = base_path('storage/firebase/bag-voting-firebase-adminsdk-fbsvc-53fb6d6b09.json');

        // Or if you want an absolute filesystem path (like in Docker)
        // $serviceAccountPath = '/var/www/html/storage/firebase/bag-voting-firebase-adminsdk-fbsvc-53fb6d6b09.json';

        $factory = (new Factory)
            ->withServiceAccount($serviceAccountPath)
            ->withDatabaseUri('https://bag-voting-default-rtdb.firebaseio.com');

        $this->database = $factory->createDatabase();
    }

    public function getDatabase()
    {
        return $this->database;
    }

    public function write($path, $data)
    {
        return $this->database->getReference($path)->set($data);
    }

    public function setData(string $path, int $value = 0)
    {
        return $this->database->getReference($path)->set($value);
    }

    public function getData(string $path)
    {
        return $this->database->getReference($path)->getValue();
    }

    public function updateData(string $path, array $data)
    {
        return $this->database->getReference($path)->update($data);
    }

    public function resetCandidate(string $candidateId)
    {
        try {
            $path = "manual_votes/{$candidateId}/count";
            $this->setData($path, 0);

            // Optionally, reset dashboard counter too
            $dashboardPath = "dashboard/votingCounts/manualVotes";
            $currentDashboard = $this->getData($dashboardPath) ?? 0;

            // if you want dashboard to reflect total reset (not cumulative)
            $this->setData($dashboardPath, 0);

            return [
                'status' => true,
                'message' => "Candidate {$candidateId} reset to 0 successfully."
            ];
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => 'Firebase reset failed: ' . $e->getMessage()
            ];
        }
    }

    public function resetAllCandidates()
    {
        try {
            $manualVotes = $this->getData('manual_votes');

            if ($manualVotes) {
                foreach ($manualVotes as $candidateId => $info) {
                    $this->setData("manual_votes/{$candidateId}/count", 0);
                }
            }

            // Reset dashboard totals too
            $this->setData('dashboard/votingCounts/manualVotes', 0);

            return [
                'status' => true,
                'message' => 'All candidates reset to 0 successfully.'
            ];
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => 'Reset all failed: ' . $e->getMessage()
            ];
        }
    }


    public function incrementCount(string $path, int $amount = 1)
    {
        $current = $this->getData($path) ?? 0;
        return $this->setData($path, $current + $amount);
    }

    public function decrementCount(string $path, int $amount = 1)
    {
        $current = $this->getData($path) ?? 0;
        $new = $current - $amount;
        return $this->setData($path, max(0, $new));
    }

    
}
