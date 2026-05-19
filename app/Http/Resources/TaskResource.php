<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'user_id'     => $this->user_id,
            'description' => $this->description,
            'status' => $this->status,
            'priority' => $this->priority,
            'user'        => new UserResource($this->whenLoaded('user')),
            'due_date' => $this->due_date?->format('Y-m-d') ,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
