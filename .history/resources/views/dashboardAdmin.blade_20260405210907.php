<!DOCTYPE html>
<html lang="en">



<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" type="image/x-icon" href="user/assets/img/favicon.ico">
    <title>Posyandu</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="user/assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="user/assets/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="user/assets/css/style.css">
    <!--[if lt IE 9]>
		<script src="user/assets/js/html5shiv.min.js"></script>
		<script src="user/assets/js/respond.min.js"></script>
	<![endif]-->
</head>

<body>
    <div class="main-wrapper">
        <div class="header">
            <div class="header-left">
                <a href="index-2.html" class="logo">
                    <img src="user/assets/img/logo.png" width="35" height="35" alt=""> <span>Posyandu</span>
                </a>
            </div>
            <a id="toggle_btn" href="javascript:void(0);"><i class="fa fa-bars"></i></a>
            <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar"><i class="fa fa-bars"></i></a>
            <ul class="nav user-menu float-right">
                <li class="nav-item dropdown has-arrow">
                    <a href="#" class="dropdown-toggle nav-link user-link" data-toggle="dropdown">
                        <span class="user-img"><img class="rounded-circle" src="user/assets/img/user.jpg" width="40" alt="Admin">
                            <span class="status online"></span></span>
                        <span>Admin</span>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="/keluar">Logout</a>
                    </div>
                </li>
            </ul>
            <div class="dropdown mobile-user-menu float-right">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="/keluar">Logout</a>
                </div>
            </div>
        </div>
        <div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title"></li>
                        <li class="active">
                            <a href="/dashboardAdmin"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
                        </li>
                        <li class="">
                            <a href="/halamanAdmin"><i class="fa fa-user-md"></i> <span>Data Balita</span></a>
                        </li>
                        <li>
                            <a href="/userAdmin"><i class="fa fa-wheelchair"></i> <span>User</span></a>
                        </li>
                        <li class="">
                            <a href="/jadwalAdmin"><i class="fa fa-heartbeat" aria-hidden="true"></i><span>Jadwal</span></a>
                        </li>
                        <li class="">
                            <a href="/imunisasiAdmin"><i class="fa fa-heartbeat" aria-hidden="true"></i><span>Imunisasi</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="page-wrapper">
            <div class="content">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
                            <span class="dash-widget-bg1"><i class="fa fa-stethoscope" aria-hidden="true"></i></span>
                            <div class="dash-widget-info text-right">
                                <h3>1</h3>
                                <span class="widget-title1">Admin <i class="fa fa-check" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
                            <span class="dash-widget-bg2"><i class="fa fa-user-o"></i></span>
                            <div class="dash-widget-info text-right">
                                <h3> {{ $totalBalita }} </h3>
                                <span class="widget-title2">Balita <i class="fa fa-check" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
                            <span class="dash-widget-bg3"><i class="fa fa-user-md" aria-hidden="true"></i></span>
                            <div class="dash-widget-info text-right">
                                <h3> {{ $totalUser }} </h3>
                                <span class="widget-title3">Pengguna <i class="fa fa-check" aria-hidden="true"></i></span>
                            </div>
                        </div>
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
        // ========================
        // Ambil data berat dengan loop (lebih ringkas)
        // ========================
        let berat = [];
        for (let i = 0; i <= 24; i++) {
            let el = document.getElementById('berat' + i);
            berat.push(el ? Number(el.value) : null);
        }

        // ========================
        // Label umur (0 - 24 bulan)
        // ========================
        let umur = [];
        for (let i = 0; i <= 24; i++) {
            umur.push(i);
        }

        // ========================
        // Data standar (contoh WHO sederhana)
        // ========================
        let normal = [4.2, 5.5, 6.6, 7.5, 8.2, 8.8, 9.3, 9.8, 10.2, 10.6, 10.9, 11.2, 11.5, 11.8, 12.1, 12.4, 12.6, 12.9, 13.2, 13.5, 13.7, 14.0, 14.3, 14.6, 14.9];
        let batasBawah = [3.2, 4.2, 5.1, 5.8, 6.4, 6.9, 7.3, 7.6, 8.0, 8.2, 8.5, 8.7, 9.0, 9.2, 9.4, 9.6, 9.8, 10.0, 10.2, 10.4, 10.6, 10.9, 11.1, 11.3, 11.5];

        // ========================
        // Konfigurasi grafik
        // ========================
        var lineChartData = {
            labels: umur,
            datasets: [{
                    label: "Berat Balita",
                    data: berat,
                    borderColor: "red",
                    fill: false,
                    tension: 0.4
                },
                {
                    label: "Normal (Standar)",
                    data: normal,
                    borderColor: "green",
                    fill: false,
                    borderDash: [5, 5]
                },
                {
                    label: "Batas Bawah",
                    data: batasBawah,
                    borderColor: "orange",
                    fill: false,
                    borderDash: [5, 5]
                }
            ]
        };

        // ========================
        // Render Chart
        // ========================
        var ctx = document.getElementById('linegraph').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: lineChartData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y + ' kg';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Umur (bulan)'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Berat (kg)'
                        }
                    }
                }
            }
        });
    </script>

    <script>
        // ========================
        // Ambil data tinggi badan
        // ========================
        let tinggi = [];
        for (let i = 0; i <= 24; i++) {
            let el = document.getElementById('tinggi' + i);
            tinggi.push(el ? Number(el.value) : null);
        }

        // ========================
        // Data standar tinggi (contoh WHO sederhana)
        // ========================
        let tinggiNormal = [49.9, 54.7, 58.4, 61.4, 63.9, 65.9, 67.6, 69.2, 70.6, 72.0, 73.3, 74.5, 75.7, 76.9, 78.0, 79.1, 80.2, 81.2, 82.3, 83.2, 84.2, 85.1, 86.0, 86.9, 87.8];

        let tinggiBatasBawah = [48.0, 52.0, 55.0, 58.0, 60.5, 62.5, 64.0, 65.5, 67.0, 68.0, 69.0, 70.0, 71.0, 72.0, 73.0, 74.0, 75.0, 76.0, 77.0, 78.0, 79.0, 80.0, 81.0, 82.0, 83.0];

        // ========================
        // Render grafik tinggi
        // ========================
        var ctxTinggi = document.getElementById('chartTinggi').getContext('2d');

        new Chart(ctxTinggi, {
            type: 'line',
            data: {
                labels: umur, // pakai label umur yang sama
                datasets: [{
                        label: "Tinggi Badan Balita",
                        data: tinggi,
                        borderColor: "blue",
                        fill: false,
                        tension: 0.4
                    },
                    {
                        label: "Tinggi Normal",
                        data: tinggiNormal,
                        borderColor: "green",
                        borderDash: [5, 5],
                        fill: false
                    },
                    {
                        label: "Batas Bawah",
                        data: tinggiBatasBawah,
                        borderColor: "orange",
                        borderDash: [5, 5],
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y + ' cm';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Umur (bulan)'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Tinggi (cm)'
                        }
                    }
                }
            }
        });
    </script>

</body>



</html>