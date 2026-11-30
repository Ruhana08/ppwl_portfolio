<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessContactMessage implements ShouldQueue
{
    use Queueable;

    // Jumlah percobaan sebelum job masuk tabel failed_jobs.
    public int $tries = 2;

    public function __construct(
        public Contact $contact
    ) {}

    public function handle(): void
    {
        sleep(3);

        Log::info('Pesan contact berhasil diproses melalui Queue.', [
            'contact_id' => $this->contact->id,
            'email' => $this->contact->email,
        ]);
    }

    public function failed(Throwable $e): void
    {
        Log::error('Job gagal untuk pesan ID '.$this->contact->id.': '.$e->getMessage(), [
            'contact_id' => $this->contact->id,
        ]);
    }
}