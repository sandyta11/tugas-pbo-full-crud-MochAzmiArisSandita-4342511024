<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('student.index', ['students' => $students]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:students,nim',
            'nama' => 'required',
            'email' => 'required|email',
            'prodi' => 'required',
            'foto' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ], [
            'nim.required' => 'NIM harus diisi.',
            'nim.unique' => 'NIM sudah digunakan.',
            'nama.required' => 'Nama harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'prodi.required' => 'Program studi harus diisi.',
            'foto.required' => 'Foto harus diupload.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPEG, JPG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $foto = $request->file('foto')->store('foto', 'public');

        $students = new Student();
        $students->nim = $request->nim;
        $students->nama = $request->nama;
        $students->email = $request->email;
        $students->prodi = $request->prodi;
        $students->foto = $foto;

        if ($students->save()) {
            return redirect('/student')->with([
                'notifikasi' => 'Data Berhasil disimpan !',
                'type' => 'success'
            ]);
        }

        if (!empty($foto) && Storage::disk('public')->exists($foto)) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->back()->with([
            'notifikasi' => 'Data gagal disimpan !',
            'type' => 'error'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect('/student');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $student = Student::where('nim', $id)->first();

        if (!$student) {
            return redirect('/student')->with([
                'notifikasi' => 'Data siswa tidak ditemukan !',
                'type' => 'error'
            ]);
        }

        return view('student.edit', ['student' => $student]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::where('nim', $id)->first();

        if (!$student) {
            return redirect('/student')->with([
                'notifikasi' => 'Data siswa tidak ditemukan !',
                'type' => 'error'
            ]);
        }

        $request->validate([
            'nim' => [
                'required',
                'unique:students,nim,' . $request->old_nim . ',nim',
            ],
            'nama' => 'required',
            'email' => 'required|email',
            'prodi' => 'required',
            'foto' => [
                $request->ganti_foto == '1' ? 'required' : 'nullable',
                'image',
                'mimes:jpeg,jpg,png',
                'max:2048',
            ],
        ], [
            'nim.required' => 'NIM harus diisi.',
            'nim.unique' => 'NIM sudah digunakan.',
            'nama.required' => 'Nama harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'prodi.required' => 'Program studi harus diisi.',
            'foto.required' => 'Foto harus diupload.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPEG, JPG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $old_foto = $student->foto;
        $foto = $old_foto;

        if ($request->ganti_foto == '1' && $request->hasFile('foto')) {
            $foto = $request->file('foto')->store('foto', 'public');
        }

        $student->nim = $request->nim;
        $student->nama = $request->nama;
        $student->email = $request->email;
        $student->prodi = $request->prodi;
        $student->foto = $foto;

        if ($student->save()) {
            if ($request->ganti_foto == '1' && !empty($old_foto) && $old_foto !== $foto && Storage::disk('public')->exists($old_foto)) {
                Storage::disk('public')->delete($old_foto);
            }

            return redirect('/student')->with([
                'notifikasi' => 'Data Berhasil diedit !',
                'type' => 'success'
            ]);
        }

        if ($request->ganti_foto == '1' && !empty($foto) && $foto !== $old_foto && Storage::disk('public')->exists($foto)) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->back()->with([
            'notifikasi' => 'Data gagal diedit !',
            'type' => 'error'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::where('nim', $id)->first();

        if (!$student) {
            return redirect('/student')->with([
                'notifikasi' => 'Data siswa tidak ditemukan !',
                'type' => 'error'
            ]);
        }

        $foto_siswa = $student->foto;

        if ($student->delete()) {
            if (!empty($foto_siswa) && Storage::disk('public')->exists($foto_siswa)) {
                Storage::disk('public')->delete($foto_siswa);
            }

            return redirect('/student')->with([
                'notifikasi' => 'Data Berhasil dihapus !',
                'type' => 'success'
            ]);
        }

        return redirect()->back()->with([
            'notifikasi' => 'Data gagal dihapus !',
            'type' => 'error'
        ]);
    }

    /**
     * Download foto siswa.
     */
    public function download(string $id)
    {
        $student = Student::where('nim', $id)->first();

        if (!$student || empty($student->foto) || !Storage::disk('public')->exists($student->foto)) {
            return redirect('/student')->with([
                'notifikasi' => 'Foto siswa tidak ditemukan !',
                'type' => 'danger'
            ]);
        }

        $extension = pathinfo($student->foto, PATHINFO_EXTENSION);
        $file_name = 'foto_' . $student->nim . '.' . $extension;

        return Storage::disk('public')->download($student->foto, $file_name);
    }

    /**
     * Preview foto siswa di browser.
     */
    public function preview(string $id)
    {
        $student = Student::where('nim', $id)->first();

        if (!$student || empty($student->foto) || !Storage::disk('public')->exists($student->foto)) {
            return redirect('/student')->with([
                'notifikasi' => 'Foto siswa tidak ditemukan !',
                'type' => 'danger'
            ]);
        }

        return response()->file(storage_path('app/public/' . $student->foto));
    }
}
