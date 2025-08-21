<?php

namespace App\Http\Resources;

use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ProductGalleriesResource;
use App\Models\Currency;
use App\Models\User;
use Illuminate\Support\Facades\App;

class OfferResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */

    public function toArray($request)
    {
        $curr = Currency::get_currency($request->currency_id);

        $lang = $request->lang;
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'category_id' => $this->category_id,
            'subcategory_id' => $this->subcategory_id,
            'childcategory_id' => $this->childcategory_id,
            'product_id' => $this->product_id,
            'title' => ($lang == 'en' ? $this->title : $this["title_$lang"]),
            'photo' => asset('/assets/images/products/' . $this->photo),
            'price' => $request->curr == 0 ? $this->price : round(($this->price / $request->curr), 2),
            'previos_price' => $this->previos_price,
            'curr' => $curr,
            'qty_in_cart' => $this->qty_in_cart,
            'percent_discount' => round((float)$this->percent_discount),
        ];
        return parent::toArray($request);
    }
}
