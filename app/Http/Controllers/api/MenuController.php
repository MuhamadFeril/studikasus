<?php

namespace App\Http\Controllers\api;

use Illuminate\Routing\Controller; // Corrected namespace for Controller
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Repositories\MenuRepository;
use App\Resources\MenuResource;
use App\Http\Requests\MenuRequest;
use App\Helpers\ResponseHelper;

class MenuController extends Controller
{
    protected $menuRepository;

    public function __construct(MenuRepository $menuRepository)
    {
        $this->menuRepository = $menuRepository;
    }

    public function index(Request $request)
    {
        try {
            $menus = $this->menuRepository->getAll();
            return ResponseHelper::success(MenuResource::collection($menus));
        } catch (\Exception $e) {
            Log::error('Gagal mengambil data menu: ' . $e->getMessage());
            return ResponseHelper::error('Gagal mengambil data menu', 403);
        }
    }

    public function show($id)
    {
        try {
            $menu = $this->menuRepository->getById($id);
            if (!$menu) {
                return ResponseHelper::error('Menu Tidak Ditemukan', 404);
            }
            return ResponseHelper::success(new MenuResource($menu));
        } catch (\Exception $e) {
            Log::error('Gagal mengambil data menu: ' . $e->getMessage());
            return ResponseHelper::error('Gagal mengambil data menu', 403);
        }
    }

    public function store(MenuRequest $request)
    {
        try {
            $data = $request->validated();
            $menu = $this->menuRepository->create($data);
            return ResponseHelper::success(new MenuResource($menu), 'Menu created successfully');
        } catch (\Exception $e) {
            Log::error('Gagal membuat menu: ' . $e->getMessage());
            return ResponseHelper::error('Gagal membuat menu', 403);
        }
    }

    public function update(MenuRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $menu = $this->menuRepository->update($id, $data);
            if (!$menu) {
                return ResponseHelper::error('Menu Tidak Ditemukan', 404);
            }
            return ResponseHelper::success(new MenuResource($menu), 'Menu updated successfully');
        } catch (\Exception $e) {
            Log::error('Gagal mengupdate menu: ' . $e->getMessage());
            return ResponseHelper::error('Gagal mengupdate menu', 403);
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->menuRepository->delete($id);
            if (!$deleted) {
                return ResponseHelper::error('Menu Tidak Ditemukan', 404);
            }
            return ResponseHelper::success(null, 'Menu berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus menu: ' . $e->getMessage());
            return ResponseHelper::error('Gagal menghapus menu', 403);
        }
    }
}
