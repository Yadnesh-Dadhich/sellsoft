<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PricebookItemsResource extends ResourceCollection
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
                    'item_code' => $page->item_code,
                    'total_qty' => $page->total_qty,
                    'unit_cost' => $page->unit_cost,
                    'list_price' => 0,
                ];
            }),
            'links' => [
                'self' => 'link-value',
            ],
        ];
    }
}
