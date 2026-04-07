<?php
  session_start();
  if( !isset($_SESSION['login'])  ){
    header('Location: index.php');
    exit;
  }
?>

<?php
  //include koneksi
  include "koneksi.php";

  $sql = mysqli_query($konek, "SELECT * FROM tb_relay");
  $data = mysqli_fetch_array($sql);

  // ambil data relay
  $lamp1 = $data['lamp1'];
  $automation = $data['automation'];
   
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="assets/img/logo.png">
    <title>TNC Net</title>

    <!-- Panggil file Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="assets/dist/js/highcharts.js"></script>
    
    <script type="text/javascript" src="assets/jquery/jquery.min.js"></script>
    
    <!-- Panggil Data Grafik -->
    <script type="text/javascript">
      var refreshid = setInterval(function(){
        $('#myGrafik').load('data.php');
      }, 2000) ;
    </script>

    <!-- Cek Nilai Realtime per 1000 second -->
    <script type="text/javascript">
      $(document).ready( function() {
        setInterval( function() {
          $("#cekgas").load('cekgas.php');
          $("#ceksuhu").load('ceksuhu.php');
        }, 1000 );
      }); 
    </script>

    <script type="text/javascript">
      //Relay Lamp 1
      function switchLamp1(value) 
        {
          if (value==true) value="ON";
          else value="OFF";
          document.getElementById('kondisi').innerHTML = value;

          //ajax untuk merubah status relay
          var xmlhttp = new XMLHttpRequest();

          xmlhttp.onreadystatechange = function()
          {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200 )
            {
              //ambil respon dari web
              document.getElementById('kondisi').innerHTML = xmlhttp.responseText;
            }
          }
          //eksekusi file PHP untuk merubah nilai database
          xmlhttp.open("GET", "lamp1.php?kondisi=" + value, true);
          //kirim data
          xmlhttp.send();
        }
      function switchAuto(value) 
        {
          if (value==true){
            value="ON";
            alert("Mode Otomatis diaktifkan");
          }else {
            value="OFF";
            alert("Mode Otomatis dinonaktifkan");
          }
          document.getElementById('kondisimode').innerHTML = value;

          //ajax untuk merubah status relay
          var xmlhttp = new XMLHttpRequest();

          xmlhttp.onreadystatechange = function()
          {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200 )
            {
              //ambil respon dari web
              document.getElementById('kondisimode').innerHTML = xmlhttp.responseText;
            }
          }
          //eksekusi file PHP untuk merubah nilai database
          xmlhttp.open("GET", "automation.php?kondisimode=" + value, true);
          //kirim data
          xmlhttp.send();
          window.location.href = 'home.php';
        }
    </script>

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>
    
    <!-- Custom styles for this template -->
    <link href="navbar-static/navbar-top.css" rel="stylesheet">
    <link href="heroes.css" rel="stylesheet">

  </head>

  <body>
  
    <nav class="navbar navbar-expand-md navbar-dark bg-dark mb-4">
      <div class="container-fluid">
        <a class="navbar-brand fst-italic" style="font-weight: bold; ">
        <img src="assets/img/logo.png" alt="" width="30" height="30">
        TNC Net
      </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
          <ul class="navbar-nav me-auto mb-2 mb-md-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#">Dashboard</a>
            </li>
          </ul>
          <div class="navbar-nav">
            <div class="nav-item text-nowrap">
              <a class="nav-link px-3" style="color: red; font-weight: bold;" href="logout.php" onclick="return confirm('apakah anda yakin logout?')">Log Out</a>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Dashboard -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center ml-3 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
        <!--Mode-->
          <!-- <div class="card text-center mb-1" style="width: 15%; background-color: #4682B4; ">
            <div class="card-body"> -->
               <!-- Switch -->
                <!-- <div class="form-check form-switch" style="font-size: 15px; ">
                  <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" onchange="switchAuto(this.checked)" <?php if($automation==1) echo "checked";?> >
                    <label class="form-check-label" for="flexSwitchCheckDefault"> <span style="color: white;" id="kondisimode"> <?php if($automation==1) echo "Otomatis Aktif"; else echo "Otomatis Tidak Aktif"; ?> </span></label> -->
                <!--Akhir Swicth-->
                <!-- </div>
            </div>
          </div> -->
        <!--Mode-->
    </div>

    <div class="myGrafik" style="width: 100%;">
      <figure class="highcharts-figure">
        <div id="myGrafik"></div>
      </figure>
    </div>

    <div style="display: flex; justify-content: center; margin-top: 10px ">

      <!-- Tampilan Gas -->
      <div class="card text-center mb-3" style="width: 15%; background-color: #737272; margin-right: 20px ">
        <div class="card-body">
          <h1>
            <span id="cekgas" style="font-size: 50px; color: white; font-weight: bold"> 0 </span> 
          </h1>
          <p class="card-text" style="font-size: 15px; color: white; font-weight: bold">GAS/ASAP</p>
        </div>
      </div> <!-- Akhir Tampilan Gas -->

      <!-- Tampilan Suhu -->
      <div class="card text-center mb-3" style="width: 15%; background-color: #3676ba; margin-right: 50px ">
        <div class="card-body">
          <h1>
            <span id="ceksuhu" style="font-size: 50px; color: white; font-weight: bold"> 0 </span> 
            <span style="font-size: 50px; color: white; font-weight: bold"> °C </span> 
          </h1>
          <p class="card-text" style="font-size: 15px; color: white; font-weight: bold">Suhu</p>
        </div>
      </div> <!-- Akhir Tampilan Suhu -->

      <!--Tampilan Lamp-->
      <?php if ($automation == 0) { ?>
        <div class="card text-center mx-3" style="width: 15%; background-color:rgb(230, 234, 238); ">
          <div class="card-body">
             <!-- Switch -->
              <div class="form-check form-switch" style="font-size: 30px; ">
                <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" onchange="switchLamp1(this.checked)" <?php if($lamp1==1) echo "checked";?> >
                  <label class="form-check-label" for="flexSwitchCheckDefault"> <span style="color: black; font-weight: bold" id="kondisi"> <?php if($lamp1==1) echo "ON"; else echo "OFF"; ?> </span></label>
              <!--Akhir Swicth-->
              </div>
          </div>
          <div class="card-footer">
            <p class="card-text" style="font-size: 15px; color: black; font-weight: bold">LAMPU</p>
          </div>
        </div><!--Lamp 1-->
      <?php } ?>

    </div> 

  <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script><script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js" integrity="sha384-zNy6FEbO50N+Cg5wap8IKA4M/ZnLJgzc6w2NqACZaK0u0FXfOWRRJOnQtpZun8ha" crossorigin="anonymous"></script><script src="dashboard/dashboard.js"></script>
  </body>
</html>