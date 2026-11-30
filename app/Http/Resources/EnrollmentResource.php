<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'user_id'     => $this->user_id,
            'course_id'   => $this->course_id,
            'enrolled_at' => $this->enrolled_at,
            'is_enrolled' => $this->enrolled_at !== null,
        ];
    }
}
