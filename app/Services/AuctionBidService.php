<?php
namespace App\Services;

use App\Repositories\AuctionBidRepository;
use App\Repositories\AuctionRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use Pusher\Pusher;

class AuctionBidService
{
    protected $bidRepo;
    protected $auctionRepo;

    public function __construct(AuctionBidRepository $bidRepo, AuctionRepository $auctionRepo)
    {
        $this->bidRepo     = $bidRepo;
        $this->auctionRepo = $auctionRepo;
    }

    public function placeBid($auctionId, $userId, $bidValue)
    {
        $auction = $this->auctionRepo->find($auctionId);

        if (! $auction->isRunning()) {
            throw new Exception("المزايدة منتهية أو غير مفعلة.");
        }

        if (! $auction->isValidBid($bidValue)) {
            throw new Exception("يجب أن تكون المزايدة بقيمة مساوية لـ min أو max فقط.");
        }
        $subscribed = DB::table('auction_subscriptions')
            ->where('auction_id', $auctionId)
            ->where('user_id', $userId)
            ->exists();

        if (! $subscribed) {
            throw new \Exception("يجب الاشتراك بالمزايدة أولاً عن طريق دفع رسوم الاشتراك.");
        }

        $bid    = $this->bidRepo->createBid($auctionId, $userId, $bidValue);
        broadcast(new \App\Events\NewBidPlaced($bid))->toOthers();

        return $bid;
    }
}
