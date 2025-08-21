<?php

namespace App\Repositories;

use App\Models\AuctionBid;

class AuctionBidRepository
{
    public function createBid(int $auctionId, int $userId, float $bidValue): AuctionBid
    {
        return AuctionBid::create([
            'auction_id' => $auctionId,
            'user_id' => $userId,
            'bid_value' => $bidValue
        ]);
    }

    public function getLatestBid(int $auctionId): ?AuctionBid
    {
        return AuctionBid::where('auction_id', $auctionId)
                         ->latest()
                         ->first();
    }

    public function getAllBids(int $auctionId)
    {
        return AuctionBid::where('auction_id', $auctionId)
                         ->with('user')
                         ->latest()
                         ->get();
    }
}
