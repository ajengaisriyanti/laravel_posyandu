<!DOCTYPE html>
<html lang="en">


<!-- index22:59-->

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
  <link rel="shortcut icon" type="image/x-icon" href="user/assets/img/logo1.png">
  <title>Posyandu</title>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="user/assets/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="user/assets/css/font-awesome.min.css">
  <link rel="stylesheet" type="text/css" href="user/assets/css/style.css">
  <!--[if lt IE 9]>
		<script src="user/assets/js/html5shiv.min.js"></script>
		<script src="user/assets/js/respond.min.js"></script>
	<![endif]-->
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
    <div class="header">
      <div class="header-left">
        <a href="#!" class="logo">
          <img src="user/assets/img/logo2.png" width="35" height="35" alt=""> <span>Posyandu</span>
        </a>
      </div>

      <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar"><i class="fa fa-bars"></i></a>
      <ul class="nav user-menu float-right">


        <li class="nav-item d-none d-sm-block">
          <a href="javascript:void(0);" target="_blank" class="btn btn-primary" onclick="window.print()">Print</a>
        </li>
        <li class="nav-item dropdown has-arrow">
          <a href="#" class="dropdown-toggle nav-link user-link" data-toggle="dropdown">
            <span class="user-img">
              <img class="rounded-circle" src="user/assets/img/user.jpg" width="24" alt="Admin">
              <span class="status online"></span>
            </span>
            <span> {{ $a->nama_orangtua }} </span>
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="/keluar">Logout</a>
          </div>
        </li>
      </ul>
      <div class="dropdown mobile-user-menu float-right">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
        <div class="dropdown-menu dropdown-menu-right">
          <a class="dropdown-item" href="/keluar">Logout</a>
        </div>
      </div>
    </div>

    <div class="" id="printableArea">

      <div style="height: 80px;"></div>
      <div class="row" style="height: 800px;">
        <div class="col-12 " style="margin-left: 60px;">
          <?php if ($a->jenis_kelamin == "perempuan") { ?>
            <div class="row" style="margin-top:-40px;background-color: lightpink;">
            <?php } else { ?>
              <div class="row" style="margin-top:-40px;background-color: lightblue;">
              <?php } ?>
              <div class="col-3">
                <img style="margin-left:-14px; width: 200px;" src="user/assets/img/kms.png" alt="">
              </div>
              <div class="col-3">
                <div>
                  <div class="card-body">
                    <div class="text-center">
                      <img style="width: 180px;" src="user/assets/img/kmsicon2.png" alt=""><br>
                      <?php if ($a->jenis_kelamin == "perempuan") { ?>
                        <span style="font-size: 16px;">Untuk Perempuan</span>
                      <?php } else { ?>
                        <span style="font-size: 16px;">Untuk Laki-Laki</span>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-6">

                <div>
                  <div class="card-body mt-4">
                    <div class="">
                      <table>
                        <tr>
                          <th>Nama</th>
                          <th>: {{ $a->nama_anak }} </th>
                        </tr>
                        <tr>
                          <th style="height: 20px;"></th>
                          <th></th>
                        </tr>
                        <tr>
                          <th>Nama Posyandu</th>
                          <th>: {{ "Nenggala Mekar" }}</th>
                        </tr>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              </div>
            </div>

            <!-- DIAGRAM KMS -->
            <div class="col-12">
              <div class="card">
                <div class="card-body text-center">

                  @foreach ($data as $a)

                  <h4>Timbanglah Anak Anda Setiap Bulan</h4>
                  <h4>Anak Sehat, Tambah Umur, Tambah Berat, Tambah Pandai</h4>

                  <!-- JENIS KELAMIN -->
                  <input type="hidden" id="jk" value="{{ $a->jenis_kelamin }}">

                  <!-- DATA BERAT & TINGGI -->
                  @for ($i = 0; $i <= 24; $i++)
                    <input type="hidden" id="berat{{ $i }}" value="{{ $a['berat'.$i] }}">
                    <input type="hidden" id="tinggi{{ $i }}" value="{{ $a['tinggi'.$i] }}">
                    @endfor

                    <!-- GRAFIK BERAT -->
                    <canvas id="linegraph"></canvas>
                    <h5 id="statusGizi" style="margin-top:10px;"></h5>

                    <!-- TABEL BERAT -->
                    <table class="table" border="1">
                      <tr>
                        @for ($i = 0; $i <= 24; $i++)
                          <td>{{ $a['berat'.$i] }}</td>
                          @endfor
                      </tr>
                    </table>

                    <!-- GRAFIK TINGGI -->
                    <canvas id="linegraph2"></canvas>
                    <h5 id="statusTinggi" style="margin-top:10px;"></h5>

                    <!-- TABEL TINGGI -->
                    <table class="table" border="1">
                      <tr>
                        @for ($i = 0; $i <= 24; $i++)
                          <td>{{ $a['tinggi'.$i] }}</td>
                          @endfor
                      </tr>
                    </table>

                    @endforeach

                </div>
              </div>
            </div>

            <!-- SCRIPT -->
            <script src="user/assets/js/jquery-3.2.1.min.js"></script>
            <script src="user/assets/js/bootstrap.min.js"></script>
            <script src="user/assets/js/Chart.bundle.js"></script>

            <script>
              document.addEventListener("DOMContentLoaded", function() {

                let jk = document.getElementById('jk').value;

                let berat = [];
                let tinggi = [];

                for (let i = 0; i <= 24; i++) {
                  berat.push(parseFloat(document.getElementById('berat' + i).value) || 0);
                  tinggi.push(parseFloat(document.getElementById('tinggi' + i).value) || 0);
                }

                // =======================
                // STANDAR BERAT
                // =======================
                let standarAtas_L = [4.8, 6.3, 7.4, 8.4, 9.2, 9.9, 10.4, 10.9, 11.4, 11.8, 12.2, 12.5, 12.9, 13.2, 13.5, 13.9, 14.2, 14.5, 14.8, 15.1, 15.4, 15.7, 16.0, 16.3, 16.7];
                let standarNormal_L = [4.2, 5.5, 6.6, 7.5, 8.2, 8.8, 9.3, 9.8, 10.2, 10.6, 10.9, 11.2, 11.5, 11.8, 12.1, 12.4, 12.6, 12.9, 13.2, 13.5, 13.7, 14.0, 14.3, 14.6, 14.9];
                let standarBawah_L = [3.2, 4.2, 5.1, 5.8, 6.4, 6.9, 7.3, 7.6, 8.0, 8.2, 8.5, 8.7, 9.0, 9.2, 9.4, 9.6, 9.8, 10.0, 10.2, 10.4, 10.6, 10.9, 11.1, 11.3, 11.5];

                let standarAtas_P = [4.5, 5.8, 6.8, 7.7, 8.4, 9.0, 9.5, 10.0, 10.4, 10.8, 11.2, 11.5, 11.8, 12.1, 12.4, 12.7, 13.0, 13.3, 13.6, 13.9, 14.2, 14.5, 14.8, 15.1, 15.4];
                let standarNormal_P = [3.9, 5.1, 6.1, 6.9, 7.6, 8.2, 8.7, 9.1, 9.5, 9.9, 10.2, 10.5, 10.8, 11.1, 11.3, 11.6, 11.9, 12.2, 12.5, 12.8, 13.0, 13.3, 13.6, 13.9, 14.2];
                let standarBawah_P = [2.9, 3.8, 4.7, 5.3, 5.9, 6.4, 6.8, 7.2, 7.5, 7.8, 8.1, 8.3, 8.6, 8.8, 9.0, 9.2, 9.4, 9.6, 9.8, 10.0, 10.2, 10.4, 10.6, 10.8, 11.0];

                let standarAtas = jk === 'L' ? standarAtas_L : standarAtas_P;
                let standarNormal = jk === 'L' ? standarNormal_L : standarNormal_P;
                let standarBawah = jk === 'L' ? standarBawah_L : standarBawah_P;

                // =======================
                // GRAFIK BERAT
                // =======================
                new Chart(document.getElementById('linegraph'), {
                  type: 'line',
                  data: {
                    labels: [...Array(25).keys()],
                    datasets: [{
                        label: "Berat Anak",
                        data: berat,
                        borderColor: "red",
                        tension: 0.4
                      },
                      {
                        label: "Atas",
                        data: standarAtas,
                        borderDash: [5, 5]
                      },
                      {
                        label: "Normal",
                        data: standarNormal,
                        borderDash: [5, 5]
                      },
                      {
                        label: "Bawah",
                        data: standarBawah,
                        borderDash: [5, 5]
                      }
                    ]
                  }
                });

                // =======================
                // GRAFIK TINGGI
                // =======================
                new Chart(document.getElementById('linegraph2'), {
                  type: 'line',
                  data: {
                    labels: [...Array(25).keys()],
                    datasets: [{
                      label: "Tinggi Anak",
                      data: tinggi,
                      borderColor: "blue",
                      tension: 0.4
                    }]
                  }
                });

                // =======================
                // STATUS GIZI
                // =======================
                function cekStatusGizi() {
                  let i = berat.length - 1;
                  while (i > 0 && berat[i] == 0) i--;

                  let b = berat[i];
                  let status = "";

                  if (b > standarAtas[i]) status = "Gemuk";
                  else if (b >= standarNormal[i]) status = "Normal";
                  else if (b >= standarBawah[i]) status = "Kurus";
                  else status = "Gizi Buruk";

                  document.getElementById("statusGizi").innerHTML =
                    "Status Gizi Anak: <b>" + status + "</b>";
                }

                // =======================
                // STATUS TINGGI
                // =======================
                function cekStatusTinggi() {

                  let tinggiAtas_L = [54, 58, 62, 65, 67, 69, 71, 73, 74, 76, 77, 78, 80, 82, 84, 86, 88, 89, 91, 92, 94, 95, 97, 98, 100];
                  let tinggiNormal_L = [50, 54, 58, 61, 63, 65, 67, 69, 70, 72, 73, 74, 76, 78, 80, 82, 84, 85, 87, 88, 90, 91, 93, 94, 96];
                  let tinggiBawah_L = [46, 50, 54, 57, 59, 61, 63, 65, 66, 68, 69, 70, 71, 73, 75, 76, 78, 79, 81, 82, 83, 85, 87, 88, 89];

                  let tinggiAtas_P = [53, 57, 61, 64, 66, 68, 70, 72, 73, 75, 76, 77, 79, 81, 83, 85, 87, 88, 90, 91, 93, 94, 96, 97, 99];
                  let tinggiNormal_P = [49, 53, 57, 60, 62, 64, 66, 68, 69, 71, 72, 73, 75, 77, 79, 81, 83, 84, 86, 87, 89, 90, 92, 93, 95];
                  let tinggiBawah_P = [45, 49, 53, 56, 58, 60, 62, 64, 65, 67, 68, 69, 71, 73, 75, 76, 78, 79, 81, 82, 83, 85, 87, 88, 89];

                  let atas = jk === 'L' ? tinggiAtas_L : tinggiAtas_P;
                  let normal = jk === 'L' ? tinggiNormal_L : tinggiNormal_P;
                  let bawah = jk === 'L' ? tinggiBawah_L : tinggiBawah_P;

                  let i = tinggi.length - 1;
                  while (i > 0 && tinggi[i] == 0) i--;

                  let t = tinggi[i];
                  let status = "";

                  if (t > atas[i]) status = "Tinggi";
                  else if (t >= normal[i]) status = "Normal";
                  else if (t >= bawah[i]) status = "Pendek";
                  else status = "Stunting";

                  document.getElementById("statusTinggi").innerHTML =
                    "Status Tinggi Anak: <b>" + status + "</b>";
                }

                cekStatusGizi();
                cekStatusTinggi();

              });
            </script>
</body>


<!-- index22:59-->

</html>