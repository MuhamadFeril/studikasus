<?php

namespace App\Http\Controllers\api;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Repositories\KategoriRepository;
use App\Resources\KategoriResource;
use App\Http\Requests\KategoriRequest;
use App\Helpers\ResponseHelper;

class KategoriController extends Controller
{
    protected $kategoriRepository;

    public function __construct(KategoriRepository $kategoriRepository)
    {
        $this->kategoriRepository = $kategoriRepository;
    }

    public function index(Request $request)
    {
        try {
            $kategoris = $this->kategoriRepository->getAll();
            return ResponseHelper::success(KategoriResource::collection($kategoris));
        } catch (\Exception $e) {
            Log::error('Gagal mengambil data kategori: ' . $e->getMessage());
            return ResponseHelper::error('Gagal mengambil data kategori', 403);
        }
    }

    public function show($id)
    {
        try {
            $kategori = $this->kategoriRepository->getById($id);
            if (!$kategori) {
                return ResponseHelper::error('Kategori Tidak Ditemukan', 404);
            }
            return ResponseHelper::success(new KategoriResource($kategori));
        } catch (\Exception $e) {
            Log::error('Gagal mengambil data kategori: ' . $e->getMessage());
            return ResponseHelper::error('Gagal mengambil data kategori', 403);
        }
    }

    public function store(KategoriRequest $request)
    {
        try {
            $data = $request->validated();
            $kategori = $this->kategoriRepository->create($data);
            return ResponseHelper::success(new KategoriResource($kategori), 'Kategori created successfully');
        } catch (\Exception $e) {
            Log::error('Gagal membuat kategori: ' . $e->getMessage());
            return ResponseHelper::error('Gagal membuat kategori', 403);
        }
    }

    public function update(KategoriRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $kategori = $this->kategoriRepository->update($id, $data);
            if (!$kategori) {
                return ResponseHelper::error('Kategori Tidak Ditemukan', 404);
            }
            return ResponseHelper::success(new KategoriResource($kategori), 'Kategori updated successfully');
        } catch (\Exception $e) {
            Log::error('Gagal mengupdate kategori: ' . $e->getMessage());
            return ResponseHelper::error('Gagal mengupdate kategori', 403);
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->kategoriRepository->delete($id);
            if (!$deleted) {
                return ResponseHelper::error('Kategori Tidak Ditemukan', 404);
            }
            return ResponseHelper::success(null, 'Kategori berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus kategori: ' . $e->getMessage());
            return ResponseHelper::error('Gagal menghapus kategori', 403);
        }
    }
}
