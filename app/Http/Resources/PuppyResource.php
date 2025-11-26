<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PuppyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'trait' => $this->resource->trait,
            'imageUrl' => $this->resource->image_url,
            'likedBy' => $this->whenLoaded('likedBy', function () {
                return $this->likedBy->pluck('id');
            }),
            'user' => new UserResource($this->whenLoaded('user')),
            'can' => [
                'delete' => $request->user()?->can('delete', $this->resource) ?? false,
                'update' => $request->user()?->can('update', $this->resource) ?? false,
            ]
        ];
    }
}
