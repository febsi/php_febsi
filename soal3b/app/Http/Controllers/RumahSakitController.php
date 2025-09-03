<?php
namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    public function index()
    {
        return RumahSakit::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_rumah_sakit' => 'required|string|max:255',
            'alamat' => 'required|string',
            'email' => 'required|email|unique:rumah_sakit',
            'telepon' => 'required|string',
        ]);
        return RumahSakit::create($data);
    }

    public function update(Request $request, RumahSakit $rumah_sakit)
    {
        $data = $request->validate([
            'nama_rumah_sakit' => 'string|max:255',
            'alamat' => 'string',
            'email' => 'email|unique:rumah_sakit,email,' . $rumah_sakit->id,
            'telepon' => 'string',
        ]);

        $rumah_sakit->update($data);
        return $rumah_sakit;
    }

    public function destroy(RumahSakit $rumah_sakit)
    {
        $rumah_sakit->delete();
        return response()->noContent();
    }
}
