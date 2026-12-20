<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'publisher_id' => $this->publisher_id,
            'judul' => $this->judul,
            'penulis' => $this->penulis,
            'isbn' => $this->isbn,
            'tahun_terbit' => $this->tahun_terbit,
            'stok' => $this->stok,
            'cover' => $this->cover,
            'deskripsi' => $this->deskripsi,
            'category' => $this->category?->nama_kategori,
            'publisher' => $this->publisher?->nama_penerbit,
        ];
    }
}
