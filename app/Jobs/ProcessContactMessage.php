<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessContactMessage implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Contact $contact
    ) {}


    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Pesan contact berhasil diproses melalui Queue.', [
            'contact_id' => $this->contact->id,
            'email' => $this->contact->email,
        ]);
    }
}
