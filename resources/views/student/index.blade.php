<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { 
      background-color: #ffe6f2; 
      font-family: 'Poppins', sans-serif; 
    }

    .navbar { 
      background: linear-gradient(90deg, #ff7eb9, #ffb6c1); 
      box-shadow: 0 3px 10px rgba(255, 105, 180, 0.3); 
    }

    .navbar-brand { 
      color: white !important; 
      font-weight: 600; 
    }

    .card { 
      border-radius: 20px; 
      border: none; 
      box-shadow: 0 4px 20px rgba(255, 182, 193, 0.3); 
    }

    h2 { 
      color: #ff4fa1; 
      font-weight: 700; 
    }

    .btn-success { 
      background-color: #ff7eb9; 
      border: none; 
    }

    .btn-success:hover { 
      background-color: #ff4fa1; 
    }

    .btn-warning { 
      background-color: #ffd966; 
      border: none; 
    }

    .btn-danger { 
      background-color: #ff6b81; 
      border: none; 
    }

    .btn-info { 
      background-color: #a3d5ff; 
      border: none; 
      color: #003366;
    }

    .btn-info:hover { 
      background-color: #7cc0ff; 
      color: white;
    }

    input.form-control { 
      border-radius: 12px; 
      border: 1.5px solid #ffcce0; 
    }

    table.table {
      border-collapse: collapse;
      border: 1.5px solid #ffcce0;
      border-radius: 12px;
      overflow: hidden;
      width: 100%;
    }

    table.table th {
      border: 1.5px solid #ffcce0;
      text-align: center;
      vertical-align: middle;
      background: linear-gradient(90deg, #ff7eb9, #ff99b3);
      color: white;
      font-weight: 600;
    }

    table.table td {
      border: 1.5px solid #ffcce0;
      text-align: center;
      vertical-align: middle;
      background-color: #ffc0d0;
      color: #3a0000;
    }

    tbody tr:nth-child(even) td {
      background-color: #ffb0c5;
    }

    tbody tr:hover td {
      background-color: #ff99b3;
      transition: 0.3s;
    }

    .foto-siswa {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #ffb6c1;
      box-shadow: 0 2px 5px rgba(255, 182, 193, 0.4);
    }

    .no-foto {
      color: #a0446a;
      font-style: italic;
    }
  </style>
</head>
<body>

<nav class="navbar px-5">
  <a class="navbar-brand" href="#">Student Manager</a>
</nav>

<div class="container mt-5">
  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2>Daftar Siswa</h2>
        <form action="{{ route('student.index') }}" method="GET" class="d-flex mt-2">
          <input type="text" name="search" class="form-control me-2" placeholder="Cari siswa..." value="{{ $search ?? '' }}" style="max-width: 250px;">
          <button class="btn btn-success" type="submit">Cari</button>
        </form>
      </div>

      <div class="align-self-end">
        <a href="{{ route('student.create') }}" class="btn btn-success">+ Tambah Siswa</a>
      </div>
    </div>

    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Foto</th>
          <th>NIS</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>Jurusan</th>
          <th>Jenis Kelamin</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($students as $index => $student)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>
              @if ($student->foto && file_exists(public_path('foto_siswa/' . $student->foto)))
                <img src="{{ asset('foto_siswa/' . $student->foto) }}" alt="Foto {{ $student->nama }}" class="foto-siswa">
              @else
                <img src="https://via.placeholder.com/60x60?text=No+Foto" class="foto-siswa" alt="Tidak ada foto">
              @endif
            </td>
            <td>{{ $student->nis }}</td>
            <td>{{ $student->nama }}</td>
            <td>{{ $student->kelas }}</td>
            <td>{{ $student->jurusan }}</td>
            <td>{{ $student->jenis_kelamin }}</td>
            <td>
              <a href="{{ route('student.show', $student->id) }}" class="btn btn-info btn-sm">Detail</a>
              <a href="{{ route('student.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ route('student.destroy', $student->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center text-muted">Belum ada data siswa.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
