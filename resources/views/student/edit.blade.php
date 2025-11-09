<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #ffe6f2; font-family: 'Poppins', sans-serif; }
    .navbar { background: linear-gradient(90deg, #ff7eb9, #ffb6c1); box-shadow: 0 3px 10px rgba(255, 105, 180, 0.3); }
    .navbar-brand { color: white !important; font-weight: 600; }
    .card { border-radius: 20px; border: none; box-shadow: 0 4px 20px rgba(255, 182, 193, 0.3); }
    h2 { color: #ff4fa1; font-weight: 700; }
    .btn-success { background-color: #ff7eb9; border: none; }
    .btn-success:hover { background-color: #ff4fa1; }
    .btn-secondary { background-color: #ffd6e0; border: none; }
    input, select { border-radius: 12px; border: 1.5px solid #ffcce0; }
  </style>
</head>
<body>

<nav class="navbar px-5">
  <a class="navbar-brand" href="#">Student Manager</a>
</nav>

<div class="container mt-5">
  <div class="card p-4">
    <h2 class="mb-4">Edit Data Siswa</h2>

    <form action="{{ route('student.update', $student->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label>NIS</label>
        <input type="text" name="nis" class="form-control" value="{{ $student->nis }}" required>
      </div>

      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $student->nama }}" required>
      </div>

      <div class="mb-3">
        <label>Kelas</label>
        <input type="text" name="kelas" class="form-control" value="{{ $student->kelas }}" required>
      </div>

      <div class="mb-3">
        <label>Jurusan</label>
        <input type="text" name="jurusan" class="form-control" value="{{ $student->jurusan }}" required>
      </div>

      <div class="mb-3">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control" required>
          <option value="Laki-laki" {{ $student->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
          <option value="Perempuan" {{ $student->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
      </div>

      <button type="submit" class="btn btn-success">Update</button>
      <a href="{{ route('student.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
</body>
</html>
