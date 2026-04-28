<!DOCTYPE html>
<html lang="en">


<!-- index22:59-->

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
          <img src="user/assets/img/logo.png" width="35" height="35" alt=""> <span>Posyandu</span>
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
                          <th>: {{ "coba" }}</th>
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
      <div class="notification-box">
        <div class="msg-sidebar notifications msg-noti">
          <div class="topnav-dropdown-header">
            <span>Messages</span>
          </div>
          <div class="drop-scroll msg-list-scroll" id="msg_list">
            <ul class="list-box">
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">R</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author">Richard Miles </span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item new-message">
                    <div class="list-left">
                      <span class="avatar">J</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author">John Doe</span>
                      <span class="message-time">1 Aug</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">T</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author"> Tarah Shropshire </span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">M</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author">Mike Litorus</span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">C</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author"> Catherine Manseau </span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">D</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author"> Domenic Houston </span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">B</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author"> Buster Wigton </span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">R</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author"> Rolland Webber </span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">C</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author"> Claire Mapes </span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">M</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author">Melita Faucher</span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">J</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author">Jeffery Lalor</span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">L</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author">Loren Gatlin</span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <a href="chat.html">
                  <div class="list-item">
                    <div class="list-left">
                      <span class="avatar">T</span>
                    </div>
                    <div class="list-body">
                      <span class="message-author">Tarah Shropshire</span>
                      <span class="message-time">12:28 AM</span>
                      <div class="clearfix"></div>
                      <span class="message-content">Lorem ipsum dolor sit amet, consectetur
                        adipiscing</span>
                    </div>
                  </div>
                </a>
              </li>
            </ul>
          </div>
          <div class="topnav-dropdown-footer">
            <a href="chat.html">See all messages</a>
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


<!-- index22:59-->

</html>