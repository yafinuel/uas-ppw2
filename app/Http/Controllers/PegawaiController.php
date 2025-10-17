<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        $keyword = $request->get('keyword');
        $data = Pegawai::with(['pekerjaan'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama', 'like', "%{$keyword}%");
            }
        )->paginate(5);
        return view('pegawai.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pekerjaan = Pekerjaan::all();
        return view('pegawai.add', compact('pekerjaan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $pekerjaanTable = (new Pekerjaan)->getTable();

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string',
            'email' => 'required|email',
            'pekerjaan_id' => 'required|exists:'.$pekerjaanTable.',id',
            'gender' => 'required|in:male,female',
            'status' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = new Pegawai();
        $data->nama = $request->nama;
        $data->email = $request->email;
        $data->gender = $request->gender;
        $data->is_active = (int) $request->status;
        $data->pekerjaan_id = $request->pekerjaan_id;

        if ($data->save()) {
            return redirect()->route('pegawai.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->back()->with('success', 'Data tidak tersimpan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pekerjaan = Pekerjaan::all();
        return view('pegawai.edit', compact('pekerjaan', 'pegawai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pekerjaanTable = (new Pekerjaan)->getTable();

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string',
            'email' => 'required|email',
            'pekerjaan_id' => 'required|exists:'.$pekerjaanTable.',id',
            'gender' => 'required|in:male,female',
            'status' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $pegawai = Pegawai::findOrFail($id);
        $pegawai->nama = $request->nama;
        $pegawai->email = $request->email;
        $pegawai->gender = $request->gender;
        $pegawai->is_active = (int) $request->status;
        $pegawai->pekerjaan_id = $request->pekerjaan_id;

        if ($pegawai->save()) {
            return redirect()->route('pegawai.index')->with('success', 'Data berhasil diupdate');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan perubahan');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        if ($pegawai->delete()) {
            return redirect()->route('pegawai.index')->with('success', 'Data berhasil dihapus');
        }

        return redirect()->route('pegawai.index')->with('error', 'Gagal menghapus data');
    }
}
