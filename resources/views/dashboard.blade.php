<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Monitoring IoT Arfan & Chelsea</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

</head>
<body>
  <!-- Header -->
  <nav class="navbar navbar-dark">
    <div class="container-fluid">
      <span class="navbar-brand mb-0 h1">🌡️ IoT Monitoring Arfan & Chelsea</span>
    </div>
  </nav>

  <!-- Content -->
  <div class="container my-4">
    <div class="row g-4">
      <!-- Card Suhu -->
      <div class="col-md-6">
        <div class="card text-center p-3">
          <div class="card-body">
            <h5 class="card-title">Suhu</h5>
            <p class="display-4 
              @if($sensor->statusSuhu() == 'Panas') text-danger glow bounce-in
              @elseif($sensor->statusSuhu() == 'Dingin') text-primary bounce-in
              @else text-success bounce-in
              @endif">
              {{ $sensor->suhu }}°C
            </p>
            <p class="text-muted">Status: {{ $sensor->statusSuhu() }}</p>
          </div>
        </div>
      </div>
  
      <!-- Card Kelembaban -->
      <div class="col-md-6">
        <div class="card text-center p-3">
          <div class="card-body">
            <h5 class="card-title">Kelembaban</h5>
            <p class="display-4 
              @if($sensor->statusKelembaban() == 'Lembab') text-info glow-blue bounce-in
              @elseif($sensor->statusKelembaban() == 'Kering') text-warning bounce-in
              @else text-success bounce-in
              @endif">
              {{ $sensor->kelembaban }}%
            </p>
            <p class="text-muted">Status: {{ $sensor->statusKelembaban() }}</p>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Card Lingkungan -->
    <div class="row mt-4">
      <div class="col-md-12">
        <div class="card text-center p-4">
          <div class="card-body">
            <h5 class="card-title">Lingkungan</h5>
            <p class="display-6 
              @if($sensor->statusLingkungan() == 'Tidak Nyaman') gradient-text breathing
              @else text-success breathing
              @endif">
              {{ $sensor->statusLingkungan() }}
            </p>
          </div>
        </div>
      </div>
    </div>               
  </div>

  <!-- Footer -->
  <footer class="text-white text-center py-3">
    <p class="mb-0">© 2025 IoT Monitoring Laravel</p>
  </footer>
</body>
</html>
