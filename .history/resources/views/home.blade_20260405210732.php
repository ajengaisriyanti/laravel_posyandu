<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Posyandu</title>

  <link rel="stylesheet" href="user/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="user/assets/css/font-awesome.min.css">
  <link rel="stylesheet" href="user/assets/css/style.css">

  <style>
    @media print {
      body {
        -webkit-print-color-adjust: exact;
      }
    }
  </style>
</head>

<body>

  @foreach ($anak as $a)

  <div class="main-wrapper">

    <!-- HEADER -->
    <div class="header">
      <div class="header-left">
        <span class="logo">Posyandu</span>
      </div>

      <ul class="nav user-menu float-right">
        <li class="nav-item">
          <button onclick="window.print()" class="btn btn-primary">Print</button>
        </li>
        <li class="nav-item">
          <span>{{ $a->nama_orangtua }}</span>
        </li>
      </ul>
    </div>

    <!-- CONTENT -->
    <div class="container mt-4">

      <!-- DATA ANAK -->
      <div class="card p-3 mb-3" style="background-color: {{ $a->jenis_kelamin == 'perempuan' ? 'lightpink' : 'lightblue' }}">
        <h4>{{ $a->nama_anak }}</h4>
        <p>Jenis Kelamin: {{ $a->jenis_kelamin }}</p>
      </div>

      <!-- ==================== GRAFIK BERAT ==================== -->
      <div class="card mb-4">
        <div class="card-body text-center">
          <h5>Grafik Berat Badan</h5>
          <canvas id="linegraph"></canvas>
        </div>
      </div>

      <!-- ==================== GRAFIK TINGGI ==================== -->
      <div class="card">
        <div class="card-body text-center">
          <h5>Grafik Tinggi Badan</h5>
          <canvas id="chartTinggi"></canvas>
        </div>
      </div>

      <!-- ==================== HIDDEN DATA ==================== -->
      @for ($i = 0; $i <= 24; $i++)
        <input type="hidden" id="berat{{ $i }}" value="{{ $a['berat'.$i] }}">
        <input type="hidden" id="tinggi{{ $i }}" value="{{ $a['tinggi'.$i] }}">
        @endfor

    </div>
  </div>

  @endforeach

  <!-- JS -->
  <script src="user/assets/js/jquery-3.2.1.min.js"></script>
  <script src="user/assets/js/bootstrap.min.js"></script>
  <script src="user/assets/js/Chart.bundle.js"></script>

  <script>
    // ========================
    // Ambil data
    // ========================
    let berat = [],
      tinggi = [],
      umur = [];

    for (let i = 0; i <= 24; i++) {
      let b = document.getElementById('berat' + i);
      let t = document.getElementById('tinggi' + i);

      berat.push(b ? Number(b.value) : null);
      tinggi.push(t ? Number(t.value) : null);
      umur.push(i);
    }

    // ========================
    // DATA STANDAR
    // ========================
    let normal = [4.2, 5.5, 6.6, 7.5, 8.2, 8.8, 9.3, 9.8, 10.2, 10.6, 10.9, 11.2, 11.5, 11.8, 12.1, 12.4, 12.6, 12.9, 13.2, 13.5, 13.7, 14.0, 14.3, 14.6, 14.9];
    let batasBawah = [3.2, 4.2, 5.1, 5.8, 6.4, 6.9, 7.3, 7.6, 8.0, 8.2, 8.5, 8.7, 9.0, 9.2, 9.4, 9.6, 9.8, 10.0, 10.2, 10.4, 10.6, 10.9, 11.1, 11.3, 11.5];

    let tinggiNormal = [49.9, 54.7, 58.4, 61.4, 63.9, 65.9, 67.6, 69.2, 70.6, 72.0, 73.3, 74.5, 75.7, 76.9, 78.0, 79.1, 80.2, 81.2, 82.3, 83.2, 84.2, 85.1, 86.0, 86.9, 87.8];
    let tinggiBatas = [48, 52, 55, 58, 60.5, 62.5, 64, 65.5, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83];

    // ========================
    // GRAFIK BERAT
    // ========================
    new Chart(document.getElementById('linegraph'), {
      type: 'line',
      data: {
        labels: umur,
        datasets: [{
            label: "Berat",
            data: berat,
            borderColor: "red",
            fill: false
          },
          {
            label: "Normal",
            data: normal,
            borderColor: "green",
            borderDash: [5, 5],
            fill: false
          },
          {
            label: "Batas Bawah",
            data: batasBawah,
            borderColor: "orange",
            borderDash: [5, 5],
            fill: false
          }
        ]
      }
    });

    // ========================
    // GRAFIK TINGGI
    // ========================
    new Chart(document.getElementById('chartTinggi'), {
      type: 'line',
      data: {
        labels: umur,
        datasets: [{
            label: "Tinggi",
            data: tinggi,
            borderColor: "blue",
            fill: false
          },
          {
            label: "Normal",
            data: tinggiNormal,
            borderColor: "green",
            borderDash: [5, 5],
            fill: false
          },
          {
            label: "Batas Bawah",
            data: tinggiBatas,
            borderColor: "orange",
            borderDash: [5, 5],
            fill: false
          }
        ]
      }
    });
  </script>

</body>

</html>