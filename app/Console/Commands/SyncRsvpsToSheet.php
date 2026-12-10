<?php

namespace App\Console\Commands;

use App\Models\Rsvp;
use App\Services\RsvpSheet;
use Illuminate\Console\Command;

class SyncRsvpsToSheet extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rsvp:sync-sheet {id? : Sync one RSVP by ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send RSVPs to the Google Sheet webhook (safe to re-run; duplicates are skipped)';

    /**
     * Execute the console command.
     */
    public function handle(RsvpSheet $sheet): int
    {
        if (! $sheet->configured()) {
            $this->error('RSVP_SHEET_URL or RSVP_SHEET_SECRET is not set.');

            return self::FAILURE;
        }

        $query = Rsvp::query()->orderBy('id');

        if ($id = $this->argument('id')) {
            $query->whereKey($id);
        }

        $rsvps = $query->get();

        if ($rsvps->isEmpty()) {
            $this->warn('No RSVPs found.');

            return self::SUCCESS;
        }

        $synced = 0;
        $failed = 0;

        foreach ($rsvps as $rsvp) {
            if ($sheet->sync($rsvp)) {
                $synced++;
                $this->line("Synced {$rsvp->passNumber()}");
            } else {
                $failed++;
                $this->warn("Failed {$rsvp->passNumber()}");
            }
        }

        $this->newLine();
        $this->info("Synced: {$synced}");

        if ($failed > 0) {
            $this->warn("Failed: {$failed}");

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
