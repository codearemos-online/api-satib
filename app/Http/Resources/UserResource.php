<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'role_id' => $this->mainRole()->id ?? 'No role',
            'role_description' => $this->mainRole()->description ?? 'No role',
            'created_at' => Carbon::parse($this->created_at)->diffForHumans(),
            //'permissions' => $this->mainRole()->permissions->pluck('name') ?? 'No permissions',
        ];
    }
}
