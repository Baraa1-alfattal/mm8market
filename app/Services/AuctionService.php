<?php

namespace App\Services;

use App\Repositories\AuctionRepository;

class AuctionService
{
    protected $auctionRepo;

    public function __construct(AuctionRepository $auctionRepo)
    {
        $this->auctionRepo = $auctionRepo;
    }

    public function create(array $data)
    {
        // validation + create
        return $this->auctionRepo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->auctionRepo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->auctionRepo->delete($id);
    }

    public function toggleStatus($id)
    {
        return $this->auctionRepo->toggle($id);
    }

    public function joinAuction($id, $userId)
    {
        return $this->auctionRepo->subscribeUser($id, $userId);
    }

    public function list()
    {
        return $this->auctionRepo->allActive();
    }

    public function get($id)
    {
        return $this->auctionRepo->find($id);
    }
}
