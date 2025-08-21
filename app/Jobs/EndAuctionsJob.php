<?php

namespace App\Jobs;

use App\Models\Auction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EndAuctionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $auctions = Auction::where('end_time', '<', now())
                       ->whereNull('winner_user_id')
                       ->get();

    foreach ($auctions as $auction) {
        $lastBid = $auction->bids()->latest()->first();

        if ($lastBid) {
            $auction->winner_user_id = $lastBid->user_id;
            $auction->save();
        }
    }
    }
}
