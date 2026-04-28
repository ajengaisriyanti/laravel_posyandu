<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" type="image/x-icon" href="user/assets/img/favicon.ico">
    <title>Posyandu</title>

    <link rel="stylesheet" href="user/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="user/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="user/assets/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="user/assets/css/style.css">
</head>

<body>
    <div class="main-wrapper">

        <!-- HEADER (TETAP) -->
        <div class="header">
            <div class="header-left">
                <a href="index-2.html" class="logo">
                    <img src="user/assets/img/logo2.png" width="40" height="35">
                    <span>Posyandu Balita</span>
                </a>
            </div>

            <ul class="nav user-menu float-right">
                <li class="nav-item dropdown has-arrow">
                    <a href="#" class="dropdown-toggle nav-link user-link" data-toggle="dropdown">
                        <span class="user-img">
                            <img class="rounded-circle" src="user/assets/img/user.jpg" width="40">
                        </span>
                        <span>Admin</span>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="/keluar">Logout</a>
                    </div>
                </li>
            </ul>
        </div>

        <!-- SIDEBAR (TETAP) -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-inner">
                <ul>
                    <li><a href="/dashboardAdmin"><i class="fa fa-dashboard"></i> Dashboard</a></li>
                    <li><a href="/halamanAdmin"><i class="fa fa-user-md"></i> Data Balita</a></li>
                    <li><a href="/userAdmin"><i class="fa fa-user-circle"></i> User</a></li>
                    <li><a href="/jadwalAdmin"><i class="fa fa-calendar"></i> Jadwal</a></li>
                    <li class="active"><a href="/imunisasiAdmin"><i class="fa fa-heartbeat"></i> Imunisasi</a></li>
                </ul>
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

</body>

</html>