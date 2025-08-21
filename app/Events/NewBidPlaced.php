<?php

namespace App\Events;

use App\Models\AuctionBid;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class NewBidPlaced implements ShouldBroadcastNow
{
     use Dispatchable, InteractsWithSockets, SerializesModels;

    public $bid;

    public function __construct(AuctionBid $bid)
    {
        $this->bid = $bid->load('user');
    }

    public function broadcastOn()
    {
        return ['auction.' . $this->bid->auction_id];
    }

    public function broadcastAs()
    {
        return 'new-bid';
    }

    public function broadcastWith()
    {
        return [
            'user' => $this->bid->user->name,
            'amount' => $this->bid->bid_value,
            'time' => $this->bid->created_at->toDateTimeString(),
        ];
    }

}
