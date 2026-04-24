<?php
namespace App\Repositories;

use App\Models\Kategori;
use App\Interfaces\KategoriInterfaces;

class KategoriRepository implements KategoriInterfaces
{
    public function getAll()
    {
        return Kategori::all();
    }

    public function getById($id)
    {
        return Kategori::findOrFail($id);
    }

    public function create(array $data)
    {
        return Kategori::create($data);
    }

    public function update($id, array $data)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->update($data);
        return $kategori;
    }

    public function delete($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        return true;
    }
}