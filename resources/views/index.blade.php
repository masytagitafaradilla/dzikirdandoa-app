<!DOCTYPE html>
<html>
<head>
    <title>Doa & Dzikir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">📿 Doa & Dzikir App</span>
  </div>
</nav>

<div class="container mt-4">
    <h3 class="text-center mb-4">Daftar Doa Harian</h3>

    <div class="row">
        @if(isset($doa) && is_array($doa))
            @foreach($doa as $item)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body d-flex flex-column">

                            <h6 class="card-title">
                                {{ $item['nama'] ?? 'Tidak ada data' }}
                            </h6>

                            <div class="mt-auto">
                                <a href="/detail/{{ $item['id'] ?? '#' }}" class="btn btn-primary btn-sm w-100">
                                    Lihat Detail
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <p class="text-center">Data tidak tersedia</p>
        @endif
    </div>
</div>

</body>
</html>