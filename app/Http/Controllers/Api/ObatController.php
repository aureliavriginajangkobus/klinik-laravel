<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ObatResource;
use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_obat' => 'required|string|max:100',
            'kategori'  => 'required|string|max:50',
            'sediaan'   => 'required|in:Tablet,Sirup,Kapsul',
            'pabrikan'  => 'required|string|max:100',
            'harga'     => 'required|integer|min:0',
            'stok'      => 'required|integer|min:0',
        ];
    }

    public function index()
    {
        return ObatResource::collection(Obat::latest()->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        return new ObatResource(Obat::create($data));
    }

    public function show(Obat $obat)
    {
        return new ObatResource($obat);
    }

    public function update(Request $request, Obat $obat)
    {
        $data = $request->validate($this->aturan());
        $obat->update($data);
        return new ObatResource($obat);
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();
        return response()->noContent();
    }
}