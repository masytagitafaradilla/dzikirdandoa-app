<!DOCTYPE html>
<html>
<head>
    <title>Detail Doa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <a href="/" class="navbar-brand">⬅ Kembali</a>
  </div>
</nav>

<div class="container mt-5">

    @if($detail)
        <div class="card shadow p-4">
            <h3 class="text-center mb-3">
                {{ $detail['nama'] ?? '-' }}
            </h3>

            <hr>

            <h5>🕌 Arab</h5>
            <p class="fs-4 text-end">
                {{ $detail['ar'] ?? '-' }}
            </p>

            <h5>🔤 Latin</h5>
            <p>
                {{ $detail['tr'] ?? '-' }}
            </p>

            <h5>📖 Arti</h5>
            <p>
                {{ $detail['idn'] ?? '-' }}
            </p>
        </div>
    @else
        <div class="alert alert-danger text-center">
            Data tidak ditemukan
        </div>
    @endif

</div>

</body>
</html>