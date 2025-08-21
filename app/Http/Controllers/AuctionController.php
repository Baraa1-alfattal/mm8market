<?php

namespace App\Http\Controllers;

use App\Services\AuctionService;
use Illuminate\Http\Request;

class AuctionController extends Controller
{
    protected $auctionService;

    public function __construct(AuctionService $auctionService)
    {
        $this->auctionService = $auctionService;
    }

    public function store(Request $request)
    {
        // dd("asdjash");
        return $this->auctionService->create($request->all());
    }

    public function update(Request $request, $id)
    {
        return $this->auctionService->update($id, $request->all());
    }

    public function destroy($id)
    {
        return $this->auctionService->delete($id);
    }

    public function toggle($id)
    {
        return $this->auctionService->toggleStatus($id);
    }

    public function index()
    {
        return $this->auctionService->list();
    }

    public function show($id)
    {
        return $this->auctionService->get($id);
    }

    public function join($id)
    {
        return $this->auctionService->joinAuction($id, auth()->user()->id);
    }
}

