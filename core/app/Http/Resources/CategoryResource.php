<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'categories_count' => $this->categories()->count(),
            'class_icon' => $this->class_icon,
            'deletable'=>$this->categories()->count()==0 && $this->adverts()->count()==0,
            'adverts_count'=>3
        ];
    }
}
