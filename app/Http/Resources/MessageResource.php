<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
       return [
               'id'      => $this->id,
               'dm_id'   => $this->dm_id,
               'salon_id'=> $this->salon_id,
               'user_id' => $this->user_id,
               'to_user_id' => $this->to_user_id,
               'contenu' => $this->contenu,
               'date'    => optional($this->date)->toIso8601String(),
               'created_at' => optional($this->created_at)->toIso8601String(),
               ];
    }
}
