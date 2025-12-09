<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendBillPaidEmail implements ShouldQueue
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
        \Illuminate\Support\Facades\Log::info("Sending Bill PAID Email for Bill ID: " . $this->bill->id);
    }
}
