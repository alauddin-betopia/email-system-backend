<?php
namespace App\Http\Services;

use App\Services\FirebaseService; // Make sure FirebaseService exists here

class DashboardCountService
{

    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    // Voting counts
    public function incrementCastedVote() {
        $this->firebase->incrementCount('dashboard/votingCounts/castedVotes');
    }

    public function incrementManualVote() {
        $this->firebase->incrementCount('dashboard/votingCounts/manualVotes');
    }

    public function incrementManualBallotPrint() {
        $this->firebase->incrementCount('dashboard/votingCounts/manualBallotPrints');
    }

    public function increment6DigitSecretKey() {
        $this->firebase->incrementCount('dashboard/votingCounts/6DigitSecretKeysActivated');
    }

    public function increment8DigitSecretKey() {
        $this->firebase->incrementCount('dashboard/votingCounts/8DigitSecretKeysActivated');
    }

    // Device counts
    public function incrementActiveDevice() {
        $this->firebase->incrementCount('dashboard/devices/activeDevicesCount');
    }

    public function decrementActiveDevice() {
        $this->firebase->decrementCount('dashboard/devices/activeDevicesCount');
    }

    public function incrementBlockedDevice() {
        $this->firebase->incrementCount('dashboard/devices/blockedDevicesCount');
    }

    public function decrementBlockedDevice() {
        $this->firebase->decrementCount('dashboard/devices/blockedDevicesCount');
    }

    // Print jobs counts
    public function incrementPrintJobCount(string $status = 'pending') {
        $this->firebase->incrementCount("dashboard/printJobsCount/{$status}");
    }

    public function decrementPrintJobCount(string $status = 'pending') {
        $this->firebase->decrementCount("dashboard/printJobsCount/{$status}");
    }

    // Get all counts
    public function getAllCounts() {
        return $this->firebase->getData('dashboard') ?? [];
    }
}
