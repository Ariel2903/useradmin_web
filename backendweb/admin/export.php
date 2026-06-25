<?php
require "../function.php";
require "../cek.php";
$tableName = $_GET['table_name'];
if(isset($_GET['mulai'])){
    $mulai = $_GET['mulai'];
    $selesai = $_GET['selesai'];
    $query = "select * from $tableName k, stock s where s.idbarang = k.idbarang and tanggal BETWEEN '$mulai' and DATE_ADD('$selesai', INTERVAL 1 DAY)";
} else {
    $query = "SELECT * FROM $tableName";
}

?>
<html>
<head>
  <title>Stock Barang Cv Alfian Multijaya</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
</head>

<body>
<div class="container">
		<h2 style="margin-left: 330px; margin-top: 30px;">Stock Barang Cv Alfian Multijaya</h2>
        <img src="aura.jpg" alt="yuki" style="  height: 100px; width: 100px; margin-left: 520px; margin-top: 10px;">
				<div class="data-tables datatable-dark">
					<table class="table table-bordered" id="mauexport" width="100%" cellspacing="0">
                    
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <?php
                                            $tbName = mysqli_query($conn, "desc $tableName");
                                            while ($data = mysqli_fetch_assoc($tbName)) :
                                            ?>
                                                <?php if($data['Field'] !== 'idbarang') :?>
                                                    <th><?= $data['Field'] ?></th>
                                                <?php endif ?>
                                            <?php endwhile ?>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        $ambilsemuadatastock = mysqli_query($conn, $query);
                                         $i = 1;
                                        while($data=mysqli_fetch_row($ambilsemuadatastock)){
                                        $namabarang = $data[1];
                                        $deskripsi = $data[2];
                                        $stock = $data[3];
                                        $idb = $data[0];
                                        $qty = $data[4];

                                        ?>

                                        <tr>
                                            <td><?php echo $i++; ?></td> 
                                            <td><?php echo $namabarang;?></td>
                                            <td><?php echo $deskripsi;?></td>
                                            <td><?php echo  $stock;?></td>
                                            <td>
                                                <?php if(!is_null($qty)) :?>
                                                    <?= $qty?>
                                                <?php endif ?>        
                                            </td>
                                        </tr>
                                  </div>


                                        <?php
                                        };

                                        ?>


                                    </tbody>

                                    
                                </table>
					
				</div>
</div>
	
<script>
$(document).ready(function() {
    $('#mauexport').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'excel', 'pdf', 'print'
        ]
    } );
} );

</script>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>

	

</body>

</html>