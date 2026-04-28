<!DOCTYPE html>
<html lang="en">


<!-- tables-datatables23:59-->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" type="image/x-icon" href="user/assets/img/favicon.ico">
    <title>Posyandu</title>
    <link rel="stylesheet" type="text/css" href="user/assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="user/assets/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="user/assets/css/dataTables.bootstrap4.min.css">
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
                    <img src="user/assets/img/logo2.png" width="40" height="35" alt=""> <span>Posyandu Balita</span>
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
                        <li>
                            <a href="/dashboardAdmin"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
                        </li>
                        <li class="">
                            <a href="/halamanAdmin"><i class="fa fa-user-md"></i> <span>Data Balita</span></a>
                        </li>
                        <li class="">
                            <a href="/userAdmin"><i class="fa fa-user-circle"></i> <span>User</span></a>
                        </li>
                        <li class="">
                            <a href="/jadwalAdmin"><i class="fa fa-calendar" aria-hidden="true"></i><span>Jadwal</span></a>
                        </li>
                        <li class="active">
                            <a href="/imunisasiAdmin"><i class="fa fa-heartbeat" aria-hidden="true"></i><span>Imunisasi</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- CONTENT -->
        <div class="page-wrapper">
            <div class="content">
                <div class="card-box">
                    <h6 class="card-title text-bold">Data Pendaftaran Imunisasi</h6>

                    <!-- TAMBAHAN SEARCH & FILTER (TIDAK MENGUBAH TABEL) -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" id="searchInput" class="form-control"
                                placeholder="Cari data...">
                        </div>
                        <div class="col-md-3">
                            <input type="date" id="filterTanggal" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <button id="resetFilter" class="btn btn-secondary">Reset</button>
                        </div>
                        <div class="col-md-2">
                            <button id="btnPrint" class="btn btn-primary">Cetak</button>
                        </div>
                    </div>

                    <!-- TABEL ASLI (TIDAK DIUBAH) -->
                    <div class="table-responsive">
                        <table id="tabelImunisasi" class="datatable table table-stripped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Orang Tua</th>
                                    <th>Nama Balita</th>
                                    <th>Agenda/Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($imunisasi as $j)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $j->nama_ortu }}</td>
                                    <td>{{ $j->nama_balita }}</td>
                                    <td>
                                        Jenis : {{ $j->agenda }} <br>
                                        Tanggal : {{ $j->tanggal_pelaksanaan }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- JS -->
    <script src="user/assets/js/jquery-3.2.1.min.js"></script>
    <script src="user/assets/js/bootstrap.min.js"></script>
    <script src="user/assets/js/jquery.dataTables.min.js"></script>
    <script src="user/assets/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function() {
            var table = $('#tabelImunisasi').DataTable();

            // SEARCH
            $('#searchInput').on('keyup', function() {
                table.search(this.value).draw();
            });

            // FILTER TANGGAL (AMBIL DARI TEXT)
            $('#filterTanggal').on('change', function() {
                var tanggal = this.value;

                $.fn.dataTable.ext.search.push(function(settings, data) {
                    var kolom = data[3]; // kolom Agenda/Tanggal

                    if (!tanggal) return true;

                    // cek apakah tanggal ada di text
                    return kolom.includes(tanggal);
                });

                table.draw();
                $.fn.dataTable.ext.search.pop();
            });

            // RESET
            $('#resetFilter').on('click', function() {
                $('#searchInput').val('');
                $('#filterTanggal').val('');
                table.search('').draw();
            });
        });
    </script>

    <script>
        $('#btnPrint').on('click', function() {

            var table = $('#tabelImunisasi').DataTable();
            var data = table.rows({
                search: 'applied'
            }).data();

            // Tanggal sekarang
            var today = new Date();
            var tanggalCetak = today.toLocaleDateString('id-ID');

            var html = `
    <html>
    <head>
        <title>Cetak Data Imunisasi</title>
        <style>
            body {
                font-family: Arial;
                margin: 40px;
            }
            .kop {
                text-align: center;
                border-bottom: 3px solid black;
                padding-bottom: 10px;
                margin-bottom: 20px;
            }
            .kop h2 {
                margin: 0;
            }
            .kop p {
                margin: 0;
                font-size: 14px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            th, td {
                border: 1px solid black;
                padding: 8px;
                font-size: 14px;
            }
            th {
                background-color: #f2f2f2;
                text-align: center;
            }
            .ttd {
                margin-top: 50px;
                width: 100%;
            }
            .ttd-kanan {
                float: right;
                text-align: center;
            }
        </style>
    </head>
    <body>

    <!-- KOP SURAT -->
    <div class="kop">
        <h2>POSYANDU NENGGALA MEKAR</h2>
        <p>Desa Suranenggala, Kecamatan Suranenggala, Kabupaten Cirebon</p>
        <p>Telp: 08xxxxxxxxxx</p>
    </div>

    <h3 style="text-align:center;">LAPORAN DATA IMUNISASI BALITA</h3>

    <p>Tanggal Cetak: ${tanggalCetak}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Orang Tua</th>
                <th>Nama Balita</th>
                <th>Agenda/Tanggal</th>
            </tr>
        </thead>
        <tbody>
    `;

            for (var i = 0; i < data.length; i++) {
                html += "<tr>";
                html += "<td>" + (i + 1) + "</td>";
                html += "<td>" + data[i][1] + "</td>";
                html += "<td>" + data[i][2] + "</td>";
                html += "<td>" + data[i][3] + "</td>";
                html += "</tr>";
            }

            html += `
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <div class="ttd">
        <div class="ttd-kanan">
            <p>Mengetahui,</p>
            <p>Kader Posyandu</p>
            <br><br><br>
            <p><b>(_____________________)</b></p>
        </div>
    </div>

    </body>
    </html>
    `;

            var printWindow = window.open('', '', 'width=900,height=700');
            printWindow.document.write(html);
            printWindow.document.close();
            printWindow.print();
        });
    </script>

</body>

</html>