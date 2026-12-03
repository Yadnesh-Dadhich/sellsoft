<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ContactsDropdownResource extends ResourceCollection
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
            'data' => $this->collection->transform(function($page) {
                return [
                    'id' => $page->id,
                    'label' => $page->first_name.' '.$page->last_name,
                    'contact_no'=>$page->office_phone ? $page->office_phone : '',
                ];
            }),
            'links' => [
                'self' => 'link-value',
            ],
        ];
    }
}
