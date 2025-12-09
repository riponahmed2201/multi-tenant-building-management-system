<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendBillCreatedEmail implements ShouldQueue
{
    use Queueable;

    public $bill;

    /**
     * Create a new job instance.
     */
    public function __construct($bill)
    {
        $this->bill = $bill;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Logic to send email would go here.
        // For demonstration, we use Log.
        \Illuminate\Support\Facades\Log::info("Sending Bill Created Email for Bill ID: " . $this->bill->id . " Amount: " . $this->bill->amount);
    }
}
