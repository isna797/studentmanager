<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = Student::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%$search%")
                         ->orWhere('nis', 'like', "%$search%")
                         ->orWhere('jurusan', 'like', "%$search%")
                         ->orWhere('kelas', 'like', "%$search%")
                         ->orWhere('jenis_kelamin', 'like', "%$search%");
        })->get();

        return view('student.index', compact('students', 'search'));
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:students',
            'nama' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'jenis_kelamin' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $namaFile = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto_siswa'), $namaFile);
            $data['foto'] = $namaFile;
        }

        Student::create($data);
        return redirect()->route('student.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'nama' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'jenis_kelamin' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($student->foto && file_exists(public_path('foto_siswa/' . $student->foto))) {
                unlink(public_path('foto_siswa/' . $student->foto));
            }

            $namaFile = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto_siswa'), $namaFile);
            $data['foto'] = $namaFile;
        }

        $student->update($data);
        return redirect()->route('student.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        if ($student->foto && file_exists(public_path('foto_siswa/' . $student->foto))) {
            unlink(public_path('foto_siswa/' . $student->foto));
        }

        $student->delete();
        return redirect()->route('student.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    // 🆕 Tambahan fungsi show untuk detail siswa
    public function show(Student $student)
    {
        return view('student.show', compact('student'));
    }
}
