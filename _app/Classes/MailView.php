<?php

namespace App\MyNamespace;

namespace App\Classes;


class MailView
{

    public $offer;

    public function __construct($offer)
    {
        $this->offer = $offer;
    }

    public function view()
    {
        $offer = $this->offer;


        return view('admin.offer.offer_notification', compact('offer'));
    }
}
