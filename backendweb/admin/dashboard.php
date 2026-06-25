<?php
require "../function.php";
require "../cek.php";

$wel = "";

$itunguser = mysqli_query($conn,"select count(iduser) as jumlahuser from login where roles='user'");
$itunguser2 = mysqli_fetch_assoc($itunguser);
$itunguser3 = $itunguser2['jumlahuser'];

$itungadmin = mysqli_query($conn,"select count(iduser) as jumlahadmin from login where roles='admin'");
$itungadmin2 = mysqli_fetch_assoc($itungadmin);
$itungadmin3 = $itungadmin2['jumlahadmin'];

$itungstock = mysqli_query($conn,"select count(idbarang) as jumlahstock from stock");
$itungstock2 = mysqli_fetch_assoc($itungstock);
$itungstock3 = $itungstock2['jumlahstock'];

$itungtotal = mysqli_query($conn,"select sum(stock) as jumlahstock from stock");
$itungtotal2 = mysqli_fetch_assoc($itungtotal);
$itungtotal3 = $itungtotal2['jumlahstock'];

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Stok Barang</title>
        <link href="../css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>

    </head>
    <body class="sb-nav-fixed" >
        <nav class="sb-topnav navbar navbar-expand navbar-dark" style="background-color:#003940;" >
            <!-- Navbar Brand -->
            <a class="navbar-brand" href="dashboard.php"><?php echo $_SESSION['nama'];?></a>
            <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button>
            <marquee style='color: white;'>Selamat Datang</marquee>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav" >
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu" style="background-color:#003940;">
                        <div class="nav">
                            <img src="aura.jpg" alt="" style=" border-radius: 90%; height: 100px; width: 100px; margin-left: 50px; margin-top: 10px;">
                            <h6 style="margin-left: 30px; margin-top:10px; color: white;">Cv Alfian Multijaya</h6>
                            <a class="nav-link" href="dashboard.php">
                                <div class="sb-nav-link-icon"><i class='fas fa-tachometer-alt' style='font-size:20px;color:#02ccff;'></i></div>
                                Dashboard
                            </a>                            
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class='fas fa-boxes' style='font-size:20px;color:#ffae00'></i></div>
                                Stock Barang
                            </a>
                            <a class="nav-link" href="masuk.php">
                                <div class="sb-nav-link-icon"><i class='fas fa-cart-plus' style='font-size:20px;color:lightgreen;'></i></div>
                                Barang Masuk
                            </a>
                            <a class="nav-link" href="keluar.php">
                                <div class="sb-nav-link-icon"><i class='fas fa-cart-plus' style='font-size:20px;color:lightblue;'></i></div>
                                Barang Keluar
                            </a>
                             <a class="nav-link" href="permintaanpelanggan.php">
                                <div class="sb-nav-link-icon"><i class='fas fa-truck' style='font-size:20px;color:#f9fc14;'></i></div>
                                Permintaan Sales Bagian Penjualan
                            </a>
                             <a class="nav-link" href="admin.php">
                                <div class="sb-nav-link-icon"><i class='fas fa-user-plus' style='font-size:20px;color:#e2dddd'></i></div>
                                Kelola Admin
                            </a>
                                <a class="nav-link" href="../logout.php">
                                <div class="sb-nav-link-icon"><i class='fas fa-power-off' style='font-size:20px;color:red'></i></div>
                                Logout
                            </a>
                        </div>  
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                <div class="container">
                    <h1 class="mt-4">Dashboard</h1>
                    <hr>
                </div>
                <div class="container">
                        <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="metric-value d-inline-block">
                                        <h2 class="mb-1">Selamat Datang</h2>
                                    </div>
                                </div>
                                <div class="welome text-center">Anda Masuk Sebagai '<?php echo $_SESSION['nama']; ?>'</div>
                            </div>
                        </div>
                </div><br>
                    <div class="container" style="margin-left: 5px;">
                        <div class="row">
                        <div class="col-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3><i class="fas fa-user"></i></h3>
                                    <div class="d-inline-block">
                                        <h2>User</h2>
                                    </div>
                                </div>
                                <div class="itunguser text-center"><h2><?php echo $itunguser3; ?></h2></div>
                        </div>
                        </div>
                        <div class="col-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3><i class="fas fa-user"></i></h3>
                                    <div class="d-inline-block">
                                        <h2>Admin</h2>
                                    </div>
                                </div>
                                <div class="itungadmin text-center"><h2><?php echo $itungadmin3; ?></h2></div>
                        </div>
                    </div>
                        <div class="col-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3><i class="fas fa-user"></i></h3>
                                    <div class="d-inline-block">
                                        <h2>Stock Barang</h2>
                                    </div>
                                </div>
                                <div class="itungstock text-center"><h2><?php echo $itungstock3; ?></h2></div>
                        </div>
                    </div> 
                    <div class="col-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3><i class="fas fa-user"></i></h3>
                                    <div class="d-inline-block">
                                        <h2>Total Barang</h2>
                                    </div>
                                </div>
                                <div class="itungtotal text-center"><h2><?php echo $itungtotal3; ?></h2></div>
                        </div>
                    </div>

                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2020</div>
                            <div>
                                <a href="#" class="text-dark">Privacy Policy</a>
                                &middot;
                                <a href="#" class="text-dark">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="../js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="../assets/demo/chart-area-demo.js"></script>
        <script src="../assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="../assets/demo/datatables-demo.js"></script>
            <script>
            $(document).ready(function() {
            $('#mau').dataTable({
                "bPaginate": true,
                "bLengthChange": false,
                "bFilter": true,
                "bInfo": false,
                "bAutoWidth": false });
            });
        </script>
    </body>
    <!-- The Modal -->
  <div class="modal fade" id="myModal">
    <div class="modal-dialog">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Tambah Barang</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <form method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="text" name="namabarang" placeholder="Nama Barang" class="form-control" required>
          <br>
          <input type="text" name="deskripsi" placeholder="Deskripsi barang" class="form-control" required>
          <br>
          <input type="number" name="stock" class="form-control" placeholder="Stock" required>
          <br>
          <input type="file" name="file" class="form-control">
          <br>
          <button type="submit" class="btn btn-primary" name="addnewbarang">Submit</button>
        </div>
    </form>  
      </div>
    </div>
  </div>
</html>
