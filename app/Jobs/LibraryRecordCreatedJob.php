<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class LibraryRecordCreatedJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $entity,
        public int $id
    ) {}

    public function handle(): void
    {
        Log::info('Створено бібліотечний запис', [
            'entity' => $this->entity,
            'id' => $this->id,
        ]);
    }
}
