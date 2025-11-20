<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PositionsTarifaireResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
     public function toArray($request)
    {
        return parent::toArray($request);
    }
}
