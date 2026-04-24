<?php

namespace App\Repositories;
use App\Models\Menu;
use App\Interfaces\MenuInterfaces;

class MenuRepository implements MenuInterfaces
{
    public function getAll()
    {
        return Menu::with('kategori')->get();
    }

    public function getById($id)
    {
        return Menu::with('kategori')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Menu::create($data);
    }

    public function update($id, array $data)
    {
        $menu = Menu::findOrFail($id);
        $menu->update($data);
        return $menu;
    }

    public function delete($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return true;
    }
}