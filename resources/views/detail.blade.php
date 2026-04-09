<!DOCTYPE html>
<html>
<head>
    <title>Detail Doa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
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

            <p class="text-muted text-center mb-3">
                {{ $detail['grup'] ?? 'Umum' }}
            </p>

            <hr>

            <h5>🕌 Arab</h5>
            <p class="fs-4 text-end">
                {{ $detail['ar'] ?? '-' }}
            </p>

            <h5>📖 Latin</h5>
            <p>
                {{ $detail['tr'] ?? '-' }}
            </p>

            <h5>🇮🇩 Terjemahan</h5>
            <p>
                {{ $detail['idn'] ?? '-' }}
            </p>

            @if(!empty($detail['notes']))
                <h5>📝 Catatan</h5>
                <p>{{ $detail['notes'] }}</p>
            @endif

            @if(!empty($detail['fawaid']))
                <h5>🌟 Faedah</h5>
                <p>{{ $detail['fawaid'] }}</p>
            @endif

            @if(!empty($detail['source']))
                <h5>📚 Sumber</h5>
                <p>{{ $detail['source'] }}</p>
            @endif
        </div>
    @else
        <div class="alert alert-danger text-center">
            Data tidak ditemukan
        </div>
    @endif

</div>

</body>
</html>