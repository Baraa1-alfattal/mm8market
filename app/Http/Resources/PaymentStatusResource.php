<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentStatusResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */

    public function toArray($request)
    {
        $lang = $request->lang;
        $name = ($lang == 'en' ? $this->name : $this["name_$lang"]);
        $text = ($lang == 'en' ? $this->text : $this["text_$lang"]);

        return [
            'id' => $this->id,
            'name' => $name == null ? '' : $name,
            'code' => $this->code,
            'text' => $text == null ? '' : $text,
            // 'color' => $this->color,
        ];
        return parent::toArray($request);
    }
}
