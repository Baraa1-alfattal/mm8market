<?php

namespace App\Http\Controllers;

use App\Services\AuctionBidService;
use Illuminate\Http\Request;

class AuctionBidController extends Controller
{
    protected $auctionBidService;

    public function __construct(AuctionBidService $auctionBidService)
    {
        $this->auctionBidService = $auctionBidService;
    }

    public function placeBid(Request $request, $auctionId)
    {
        return $this->auctionBidService->placeBid($auctionId, auth()->user()->id, $request->bid_value);
    }
}

