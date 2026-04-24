<?php
namespace App\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Resources\MenuResource;

class KategoriResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'menus' => MenuResource::collection($this->whenLoaded('menus') ?: $this->menus),
        ];
    }
}