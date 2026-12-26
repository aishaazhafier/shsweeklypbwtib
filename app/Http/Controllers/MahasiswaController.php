<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $datas = Mahasiswa::when($search, function ($query, $search) {
            return $query->where('nim', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%")
                ->orWhere('nohp', 'like', "%{$search}%")
                ->orWhere('prodi', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        return view('datamahasiswa', compact('datas', 'search'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
        $input = $request->except(['foto', '_token']);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $input['foto'] = $filename;
        }

        Mahasiswa::create($input);

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Ditambahkan Euyy!!');
    }

    public function getMahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampildata', compact('data'));
    }

    public function editmahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);

        $input = $request->except(['foto', '_token', '_method']);

        if ($request->hasFile('foto')) {
            if ($data->foto && File::exists(public_path('images/' . $data->foto))) {
                File::delete(public_path('images/' . $data->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $input['foto'] = $filename;
        }

        $data->update($input);

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Diubah Euyy!!');
    }

    public function hapusdata($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Dihapus Euyy!!');
    }
}