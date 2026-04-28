<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posyandu</title>

    <link rel="stylesheet" href="user/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="user/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="user/assets/css/style.css">
</head>

<body>

    <div class="main-wrapper">

        <!-- HEADER -->
        <div class="header">
            <div class="header-left">
                <span class="logo">Posyandu</span>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="page-wrapper">
            <div class="content">

                <!-- CARD -->
                <div class="row">
                    <div class="col-md-4">
                        <h3>Total Balita: {{ $totalBalita }}</h3>
                    </div>
                    <div class="col-md-4">
                        <h3>Total User: {{ $totalUser }}</h3>
                    </div>
                </div>

                <!-- GRAFIK BERAT -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h4>Grafik Berat Badan</h4>
                        <canvas id="chartBerat"></canvas>
                    </div>
                </div>

                <!-- GRAFIK TINGGI -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h4>Grafik Tinggi Badan</h4>
                        <canvas id="chartTinggi"></canvas>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- JS -->
    <script src="user/assets/js/jquery-3.2.1.min.js"></script>
    <script src="user/assets/js/bootstrap.min.js"></script>
    <script src="user/assets/js/Chart.bundle.js"></script>

    <script>
        // ========================
        // DATA UMUR
        // ========================
        let umur = [];
        for (let i = 0; i <= 24; i++) {
            umur.push(i);
        }

        // ========================
        // DATA BERAT
        // ========================
        let berat = [];
        for (let i = 0; i <= 24; i++) {
            let el = document.getElementById('berat' + i);
            berat.push(el ? Number(el.value) : null);
        }

        let normalBerat = [4.2, 5.5, 6.6, 7.5, 8.2, 8.8, 9.3, 9.8, 10.2, 10.6, 10.9, 11.2, 11.5, 11.8, 12.1, 12.4, 12.6, 12.9, 13.2, 13.5, 13.7, 14.0, 14.3, 14.6, 14.9];
        let batasBawahBerat = [3.2, 4.2, 5.1, 5.8, 6.4, 6.9, 7.3, 7.6, 8.0, 8.2, 8.5, 8.7, 9.0, 9.2, 9.4, 9.6, 9.8, 10.0, 10.2, 10.4, 10.6, 10.9, 11.1, 11.3, 11.5];

        new Chart(document.getElementById('chartBerat'), {
            type: 'line',
            data: {
                labels: umur,
                datasets: [{
                        label: "Berat Balita",
                        data: berat,
                        borderColor: "red",
                        fill: false
                    },
                    {
                        label: "Normal",
                        data: normalBerat,
                        borderColor: "green",
                        borderDash: [5, 5],
                        fill: false
                    },
                    {
                        label: "Batas Bawah",
                        data: batasBawahBerat,
                        borderColor: "orange",
                        borderDash: [5, 5],
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ctx.dataset.label + ": " + ctx.parsed.y + " kg"
                        }
                    }
                }
            }
        });

        // ========================
        // DATA TINGGI
        // ========================
        let tinggi = [];
        for (let i = 0; i <= 24; i++) {
            let el = document.getElementById('tinggi' + i);
            tinggi.push(el ? Number(el.value) : null);
        }

        let normalTinggi = [49.9, 54.7, 58.4, 61.4, 63.9, 65.9, 67.6, 69.2, 70.6, 72.0, 73.3, 74.5, 75.7, 76.9, 78.0, 79.1, 80.2, 81.2, 82.3, 83.2, 84.2, 85.1, 86.0, 86.9, 87.8];
        let batasBawahTinggi = [48, 52, 55, 58, 60.5, 62.5, 64, 65.5, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83];

        new Chart(document.getElementById('chartTinggi'), {
            type: 'line',
            data: {
                labels: umur,
                datasets: [{
                        label: "Tinggi Balita",
                        data: tinggi,
                        borderColor: "blue",
                        fill: false
                    },
                    {
                        label: "Normal",
                        data: normalTinggi,
                        borderColor: "green",
                        borderDash: [5, 5],
                        fill: false
                    },
                    {
                        label: "Batas Bawah",
                        data: batasBawahTinggi,
                        borderColor: "orange",
                        borderDash: [5, 5],
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ctx.dataset.label + ": " + ctx.parsed.y + " cm"
                        }
                    }
                }
            }
        });
    </script>

</body>

</html>