<?php

namespace App\Jobs\Order;

use App\Mail\Order\StoreMail;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class StoreJob implements ShouldQueue
{
    use Queueable;

    protected Order $order;
    protected string $email;

    /**
     * Create a new job instance.
     */
    public function __construct(Order $order, string $email)
    {
        $this->order = $order;
        $this->email = $email;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->email)->send(new StoreMail($this->order));
    }
}
