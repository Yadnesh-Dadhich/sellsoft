<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ItemsDropdownResource extends ResourceCollection
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'data' => $this->collection->transform(function ($page) {
                return [
                    'item_id' => $page->id,
                    'item_name' => $page->item_name,
                    'product_type' => $page->product_type,
                    'hsn_no' => $page->hsn_no,
                    'order_qty' => 1,
                    'item_discount' => 0,
                    'item_price' => $page->unit_cost,
                    'cgst_percent' => $page->cgst_percent,
                    'sgst_percent' => $page->sgst_percent,
                    // 'shipping_cost' => $page->shipping_cost,
                    // 'disable' => $page->unit_cost != 0 ? true : false, // code to keep item cost field disabled if its already filled
                    'disable' => false,
                ];
            }),
            'links' => [
                'self' => 'link-value',
            ],
        ];
    }
}
