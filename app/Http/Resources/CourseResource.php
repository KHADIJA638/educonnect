<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */public function toArray($request)
{
    return [
        'id'=>$this->id,
        'title'=>$this->title,
        'description'=>$this->description,
        'teacher'=> new UserResource($this->whenLoaded('teacher')),
        'students_count' => $this->students()->count(),
        'created_at'=>$this->created_at,
        'updated_at'=>$this->updated_at,
    ];
}

}
