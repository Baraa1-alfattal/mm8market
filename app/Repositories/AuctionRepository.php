<?php

namespace App\Repositories;

namespace App\Repositories;

use App\Models\Auction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AuctionRepository
{
    public function create(array $data): Auction
    {
        return Auction::create($data);
    }

    public function update(int $id, array $data): Auction
    {
        $auction = Auction::findOrFail($id);
        $auction->update($data);
        return $auction;
    }

    public function delete(int $id): bool
    {
        return Auction::destroy($id);
    }

    public function toggle(int $id): Auction
    {
        $auction = Auction::findOrFail($id);
        $auction->is_active = !$auction->is_active;
        $auction->save();
        return $auction;
    }

    public function allActive()
    {
        return Auction::where('is_active', true)
                      ->where('start_time', '<=', now())
                      ->where('end_time', '>=', now())
                      ->get();
    }

    public function find(int $id): Auction
    {
        return Auction::with('bids.user')->findOrFail($id);
    }

    public function subscribeUser(int $auctionId, int $userId)
{
    // تأكد من عدم الاشتراك مسبقًا
    DB::table('auction_subscriptions')->updateOrInsert(
        ['auction_id' => $auctionId, 'user_id' => $userId],
        ['subscribed_at' => now()]
    );
    return true;
}


    public function setWinner(int $auctionId, int $userId)
    {
        $auction = $this->find($auctionId);
        $auction->winner_user_id = $userId;
        $auction->save();
        return $auction;
    }
}
