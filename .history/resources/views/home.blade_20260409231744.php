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
            <div class="col-12 ">
              <div class="card">
                <div class="card-body text-center">
                  <div class="text-center">
                    <h4>Timbanglah Anak Anda Setiap Bulan</h4>
                    <h4>Anak Sehat, Tambah Umur, Tambah Berat, Tambah Pandai</h4>
                  </div>
                  <canvas id="linegraph"></canvas>
                  <table class="table" border="2" style="margin-top: -25px; ">

                    <tr>
                      <td style="width: 40px;"> </td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                    </tr>
                    <tr>
                      <input type="hidden" id="berat0" name="berat0" value="{{ $a->berat0 }}">
                      <input type="hidden" id="berat1" name="berat1" value="{{ $a->berat1 }}">
                      <input type="hidden" id="berat2" name="berat2" value="{{ $a->berat2 }}">
                      <input type="hidden" id="berat3" name="berat3" value="{{ $a->berat3 }}">
                      <input type="hidden" id="berat4" name="berat4" value="{{ $a->berat4 }}">
                      <input type="hidden" id="berat5" name="berat5" value="{{ $a->berat5 }}">
                      <input type="hidden" id="berat6" name="berat6" value="{{ $a->berat6 }}">
                      <input type="hidden" id="berat7" name="berat7" value="{{ $a->berat7 }}">
                      <input type="hidden" id="berat8" name="berat8" value="{{ $a->berat8 }}">
                      <input type="hidden" id="berat9" name="berat9" value="{{ $a->berat9 }}">
                      <input type="hidden" id="berat10" name="berat10" value="{{ $a->berat10 }}">
                      <input type="hidden" id="berat11" name="berat11" value="{{ $a->berat11 }}">
                      <input type="hidden" id="berat12" name="berat12" value="{{ $a->berat12 }}">
                      <input type="hidden" id="berat13" name="berat13" value="{{ $a->berat13 }}">
                      <input type="hidden" id="berat14" name="berat14" value="{{ $a->berat14 }}">
                      <input type="hidden" id="berat15" name="berat15" value="{{ $a->berat15 }}">
                      <input type="hidden" id="berat16" name="berat16" value="{{ $a->berat16 }}">
                      <input type="hidden" id="berat17" name="berat17" value="{{ $a->berat17 }}">
                      <input type="hidden" id="berat18" name="berat18" value="{{ $a->berat18 }}">
                      <input type="hidden" id="berat19" name="berat19" value="{{ $a->berat19 }}">
                      <input type="hidden" id="berat20" name="berat20" value="{{ $a->berat20 }}">
                      <input type="hidden" id="berat21" name="berat21" value="{{ $a->berat21 }}">
                      <input type="hidden" id="berat22" name="berat22" value="{{ $a->berat22 }}">
                      <input type="hidden" id="berat23" name="berat23" value="{{ $a->berat23 }}">
                      <input type="hidden" id="berat24" name="berat24" value="{{ $a->berat24 }}">
                      <input type="hidden" id="tinggi0" name="tinggi0" value="{{ $a->tinggi0 }}">
                      <input type="hidden" id="tinggi1" name="tinggi1" value="{{ $a->tinggi1 }}">
                      <input type="hidden" id="tinggi2" name="tinggi2" value="{{ $a->tinggi2 }}">
                      <input type="hidden" id="tinggi3" name="tinggi3" value="{{ $a->tinggi3 }}">
                      <input type="hidden" id="tinggi4" name="tinggi4" value="{{ $a->tinggi4 }}">
                      <input type="hidden" id="tinggi5" name="tinggi5" value="{{ $a->tinggi5 }}">
                      <input type="hidden" id="tinggi6" name="tinggi6" value="{{ $a->tinggi6 }}">
                      <input type="hidden" id="tinggi7" name="tinggi7" value="{{ $a->tinggi7 }}">
                      <input type="hidden" id="tinggi8" name="tinggi8" value="{{ $a->tinggi8 }}">
                      <input type="hidden" id="tinggi9" name="tinggi9" value="{{ $a->tinggi9 }}">
                      <input type="hidden" id="tinggi10" name="tinggi10" value="{{ $a->tinggi10 }}">
                      <input type="hidden" id="tinggi11" name="tinggi11" value="{{ $a->tinggi11 }}">
                      <input type="hidden" id="tinggi12" name="tinggi12" value="{{ $a->tinggi12 }}">
                      <input type="hidden" id="tinggi13" name="tinggi13" value="{{ $a->tinggi13 }}">
                      <input type="hidden" id="tinggi14" name="tinggi14" value="{{ $a->tinggi14 }}">
                      <input type="hidden" id="tinggi15" name="tinggi15" value="{{ $a->tinggi15 }}">
                      <input type="hidden" id="tinggi16" name="tinggi16" value="{{ $a->tinggi16 }}">
                      <input type="hidden" id="tinggi17" name="tinggi17" value="{{ $a->tinggi17 }}">
                      <input type="hidden" id="tinggi18" name="tinggi18" value="{{ $a->tinggi18 }}">
                      <input type="hidden" id="tinggi19" name="tinggi19" value="{{ $a->tinggi19 }}">
                      <input type="hidden" id="tinggi20" name="tinggi20" value="{{ $a->tinggi20 }}">
                      <input type="hidden" id="tinggi21" name="tinggi21" value="{{ $a->tinggi21 }}">
                      <input type="hidden" id="tinggi22" name="tinggi22" value="{{ $a->tinggi22 }}">
                      <input type="hidden" id="tinggi23" name="tinggi23" value="{{ $a->tinggi23 }}">
                      <input type="hidden" id="tinggi24" name="tinggi24" value="{{ $a->tinggi24 }}">
                      <td style="width: 40px;"> {{ $a->berat0 }} </td>
                      <td style="width: 40px;">{{ $a->berat1 }} </td>
                      <td style="width: 40px;">{{ $a->berat2 }} </td>
                      <td style="width: 40px;">{{ $a->berat3 }} </td>
                      <td style="width: 40px;">{{ $a->berat4 }} </td>
                      <td style="width: 40px;">{{ $a->berat5 }} </td>
                      <td style="width: 40px;">{{ $a->berat6 }} </td>
                      <td style="width: 40px;">{{ $a->berat7 }} </td>
                      <td style="width: 40px;">{{ $a->berat8 }} </td>
                      <td style="width: 40px;">{{ $a->berat9 }} </td>
                      <td style="width: 40px;">{{ $a->berat10 }} </td>
                      <td style="width: 40px;">{{ $a->berat11 }} </td>
                      <td style="width: 40px;">{{ $a->berat12 }} </td>
                      <td style="width: 40px;">{{ $a->berat13 }} </td>
                      <td style="width: 40px;">{{ $a->berat14 }} </td>
                      <td style="width: 40px;">{{ $a->berat15 }} </td>
                      <td style="width: 40px;">{{ $a->berat16 }} </td>
                      <td style="width: 40px;">{{ $a->berat17 }} </td>
                      <td style="width: 40px;">{{ $a->berat18 }} </td>
                      <td style="width: 40px;">{{ $a->berat19 }} </td>
                      <td style="width: 40px;">{{ $a->berat20 }} </td>
                      <td style="width: 40px;">{{ $a->berat21 }} </td>
                      <td style="width: 40px;">{{ $a->berat22 }} </td>
                      <td style="width: 40px;">{{ $a->berat23 }} </td>
                      <td style="width: 40px;">{{ $a->berat24 }} </td>
                    </tr>
                    @endforeach
                  </table>
                  <canvas id="linegraph2"></canvas>
                  <table class="table" border="2" style="margin-top: -25px; ">

                    <tr>
                      <td style="width: 40px;"> </td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                      <td style="width: 40px;"></td>
                    </tr>

                    <input type="hidden" id="berat0" name="berat0" value="{{ $a->berat0 }}">
                    <input type="hidden" id="berat1" name="berat1" value="{{ $a->berat1 }}">
                    <input type="hidden" id="berat2" name="berat2" value="{{ $a->berat2 }}">
                    <input type="hidden" id="berat3" name="berat3" value="{{ $a->berat3 }}">
                    <input type="hidden" id="berat4" name="berat4" value="{{ $a->berat4 }}">
                    <input type="hidden" id="berat5" name="berat5" value="{{ $a->berat5 }}">
                    <input type="hidden" id="berat6" name="berat6" value="{{ $a->berat6 }}">
                    <input type="hidden" id="berat7" name="berat7" value="{{ $a->berat7 }}">
                    <input type="hidden" id="berat8" name="berat8" value="{{ $a->berat8 }}">
                    <input type="hidden" id="berat9" name="berat9" value="{{ $a->berat9 }}">
                    <input type="hidden" id="berat10" name="berat10" value="{{ $a->berat10 }}">
                    <input type="hidden" id="berat11" name="berat11" value="{{ $a->berat11 }}">
                    <input type="hidden" id="berat12" name="berat12" value="{{ $a->berat12 }}">
                    <input type="hidden" id="berat13" name="berat13" value="{{ $a->berat13 }}">
                    <input type="hidden" id="berat14" name="berat14" value="{{ $a->berat14 }}">
                    <input type="hidden" id="berat15" name="berat15" value="{{ $a->berat15 }}">
                    <input type="hidden" id="berat16" name="berat16" value="{{ $a->berat16 }}">
                    <input type="hidden" id="berat17" name="berat17" value="{{ $a->berat17 }}">
                    <input type="hidden" id="berat18" name="berat18" value="{{ $a->berat18 }}">
                    <input type="hidden" id="berat19" name="berat19" value="{{ $a->berat19 }}">
                    <input type="hidden" id="berat20" name="berat20" value="{{ $a->berat20 }}">
                    <input type="hidden" id="berat21" name="berat21" value="{{ $a->berat21 }}">
                    <input type="hidden" id="berat22" name="berat22" value="{{ $a->berat22 }}">
                    <input type="hidden" id="berat23" name="berat23" value="{{ $a->berat23 }}">
                    <input type="hidden" id="berat24" name="berat24" value="{{ $a->berat24 }}">
                    <input type="hidden" id="tinggi0" name="tinggi0" value="{{ $a->tinggi0 }}">
                    <input type="hidden" id="tinggi1" name="tinggi1" value="{{ $a->tinggi1 }}">
                    <input type="hidden" id="tinggi2" name="tinggi2" value="{{ $a->tinggi2 }}">
                    <input type="hidden" id="tinggi3" name="tinggi3" value="{{ $a->tinggi3 }}">
                    <input type="hidden" id="tinggi4" name="tinggi4" value="{{ $a->tinggi4 }}">
                    <input type="hidden" id="tinggi5" name="tinggi5" value="{{ $a->tinggi5 }}">
                    <input type="hidden" id="tinggi6" name="tinggi6" value="{{ $a->tinggi6 }}">
                    <input type="hidden" id="tinggi7" name="tinggi7" value="{{ $a->tinggi7 }}">
                    <input type="hidden" id="tinggi8" name="tinggi8" value="{{ $a->tinggi8 }}">
                    <input type="hidden" id="tinggi9" name="tinggi9" value="{{ $a->tinggi9 }}">
                    <input type="hidden" id="tinggi10" name="tinggi10" value="{{ $a->tinggi10 }}">
                    <input type="hidden" id="tinggi11" name="tinggi11" value="{{ $a->tinggi11 }}">
                    <input type="hidden" id="tinggi12" name="tinggi12" value="{{ $a->tinggi12 }}">
                    <input type="hidden" id="tinggi13" name="tinggi13" value="{{ $a->tinggi13 }}">
                    <input type="hidden" id="tinggi14" name="tinggi14" value="{{ $a->tinggi14 }}">
                    <input type="hidden" id="tinggi15" name="tinggi15" value="{{ $a->tinggi15 }}">
                    <input type="hidden" id="tinggi16" name="tinggi16" value="{{ $a->tinggi16 }}">
                    <input type="hidden" id="tinggi17" name="tinggi17" value="{{ $a->tinggi17 }}">
                    <input type="hidden" id="tinggi18" name="tinggi18" value="{{ $a->tinggi18 }}">
                    <input type="hidden" id="tinggi19" name="tinggi19" value="{{ $a->tinggi19 }}">
                    <input type="hidden" id="tinggi20" name="tinggi20" value="{{ $a->tinggi20 }}">
                    <input type="hidden" id="tinggi21" name="tinggi21" value="{{ $a->tinggi21 }}">
                    <input type="hidden" id="tinggi22" name="tinggi22" value="{{ $a->tinggi22 }}">
                    <input type="hidden" id="tinggi23" name="tinggi23" value="{{ $a->tinggi23 }}">
                    <input type="hidden" id="tinggi24" name="tinggi24" value="{{ $a->tinggi24 }}">


                    <tr>
                      <td style="width: 40px;"> {{ $a->tinggi0 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi1 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi2 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi3 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi4 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi5 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi6 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi7 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi8 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi9 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi10 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi11 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi12 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi13 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi14 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi15 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi16 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi17 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi18 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi19 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi20 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi21 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi22 }} </td>
                      <td style="width: 40px;">{{ $a->tinggi23 }} </td>
                    </tr>

                  </table>
                </div>
              </div>
            </div>
        </div>
      </div>


    </div>
    <div class="sidebar-overlay" data-reff=""></div>
    <script src="user/assets/js/jquery-3.2.1.min.js"></script>
    <script src="user/assets/js/popper.min.js"></script>
    <script src="user/assets/js/bootstrap.min.js"></script>
    <script src="user/assets/js/jquery.slimscroll.js"></script>
    <script src="user/assets/js/Chart.bundle.js"></script>
    <script src="user/assets/js/chart.js"></script>
    <script src="user/assets/js/app.js"></script>

    <script>
      function printPageArea(areaID) {
        var printContent = document.getElementById(areaID).innerHTML;
        var originalContent = document.body.innerHTML;
        document.body.innerHTML = printContent;
        window.print();

      }
    </script>


    <script>
      // Ambil data otomatis (lebih rapi)
      let berat = [];
      let tinggi = [];

      for (let i = 0; i <= 24; i++) {
        let b = document.getElementById('berat' + i);
        let t = document.getElementById('tinggi' + i);

        berat.push(b ? parseFloat(b.value) || 0 : 0);
        tinggi.push(t ? parseFloat(t.value) || 0 : 0);
      }

      // Label umur
      let labels = [];
      for (let i = 0; i <= 24; i++) {
        labels.push(i);
      }

      // DATA BERAT
      var lineChartData = {
        labels: labels,
        datasets: [{
          label: "Berat Badan (Kg)",
          data: berat,
          borderColor: "#ff0000",
          backgroundColor: "rgba(255,0,0,0.1)",
          tension: 0.4,
          fill: true,
          pointRadius: 4,
          pointBackgroundColor: "#ff0000"
        }]
      };

      // DATA TINGGI
      var lineChartData2 = {
        labels: labels,
        datasets: [{
          label: "Tinggi Badan (Cm)",
          data: tinggi,
          borderColor: "#007bff",
          backgroundColor: "rgba(0,123,255,0.1)",
          tension: 0.4,
          fill: true,
          pointRadius: 4,
          pointBackgroundColor: "#007bff"
        }]
      };

      // CONFIG GRAFIK (BIAR RAPIH)
      const configOption = {
        responsive: true,
        plugins: {
          legend: {
            display: true,
            position: 'top'
          }
        },
        scales: {
          x: {
            title: {
              display: true,
              text: 'Umur (Bulan)'
            }
          },
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Nilai'
            }
          }
        }
      };

      // INISIALISASI CHART
      new Chart(document.getElementById("chartBerat"), {
        type: 'line',
        data: lineChartData,
        options: configOption
      });

      new Chart(document.getElementById("chartTinggi"), {
        type: 'line',
        data: lineChartData2,
        options: configOption
      });
    </script>

</body>


<!-- index22:59-->

</html>