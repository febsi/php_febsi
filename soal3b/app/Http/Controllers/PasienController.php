<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request) {
        $query = Pasien::with('rumahSakit');
        if ($request->rumah_sakit_id) {
            $query->where('rumah_sakit_id', $request->rumah_sakit_id);
        }
        return $query->get();
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
            'rumah_sakit_id' => 'required|exists:rumah_sakit,id',
        ]);
        return Pasien::create($data);
    }

    public function destroy(Pasien $pasien) {
        $pasien->delete();
        return response()->noContent();
    }
}
