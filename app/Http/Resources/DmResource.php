<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DmResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'        => $this->id,
            'user1_id'  => $this->user1_id,
            'user2_id'  => $this->user2_id,
        ];
    }
}
