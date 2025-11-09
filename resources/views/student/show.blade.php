<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #ffe6f2; font-family: 'Poppins', sans-serif; }
    .navbar { background: linear-gradient(90deg, #ff7eb9, #ffb6c1); box-shadow: 0 3px 10px rgba(255, 105, 180, 0.3); }
    .navbar-brand { color: white !important; font-weight: 600; }
    .card { border-radius: 20px; border: none; box-shadow: 0 4px 20px rgba(255, 182, 193, 0.3); }
    h2 { color: #ff4fa1; font-weight: 700; }
    .btn-secondary { background-color: #ffd6e0; border: none; }
    .profile-img { width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 5px solid #ffb6c1; }
  </style>
</head>
<body>

<nav class="navbar px-5">
  <a class="navbar-brand" href="#">Student Manager</a>
</nav>

<div class="container mt-5">
  <div class="card p-4 text-center">
    <h2>Detail Siswa</h2>
    <div class="mt-3">
      @if ($student->foto)
        <img src="{{ asset('foto_siswa/' . $student->foto) }}" class="profile-img mb-3">
      @else
        <img src="https://via.placeholder.com/150" class="profile-img mb-3">
      @endif

      <table class="table table-bordered mt-3" style="background-color:#fff0f5;">
        <tr>
          <th style="width: 200px;">NIS</th>
          <td>{{ $student->nis }}</td>
        </tr>
        <tr>
          <th>Nama</th>
          <td>{{ $student->nama }}</td>
        </tr>
        <tr>
          <th>Kelas</th>
          <td>{{ $student->kelas }}</td>
        </tr>
        <tr>
          <th>Jurusan</th>
          <td>{{ $student->jurusan }}</td>
        </tr>
        <tr>
          <th>Jenis Kelamin</th>
          <td>{{ $student->jenis_kelamin }}</td>
        </tr>
      </table>

      <a href="{{ route('student.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </div>
  </div>
</div>

</body>
</html>
