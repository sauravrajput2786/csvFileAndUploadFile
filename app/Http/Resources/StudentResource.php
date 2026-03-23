<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {   // Why $this instead of $student?
        //Because Laravel internally wraps your model inside the Resource
        return [
            // Basic fields 
                 
           'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'course'     => $this->course,
            'role'       => $this->role,
            'status'     => $this->status,
            'is_admin'   => $this->isAdmin(),
            'image_url' => $this->image ? asset('storage/'.$this->image) : null,
            // Agar image exist karti hai → full URL return karo or us url ko db k image column me store kara do
            'created_at' => $this->created_at?->format('d-m-Y H:i:s'),
            'deleted_at' => $this->deleted_at?->format('d-m-Y H:i:s'),

        ];
    }
}
