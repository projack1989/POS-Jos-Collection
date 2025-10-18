<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Toko Semangat Jaya | Invoice - <?php echo $d_tgl_transaksi; ?></title>
  <!-- Tell the browser to be responsive to screen width -->

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>
<!-- <body> -->
<body>
<div class="wrapper">
  <!-- Main content -->
  <section class="invoice">
    <!-- title row -->
    <div class="row">
      <div class="col-xs-12">
        <h2 class="page-header">
          <i class="fa fa-globe"></i> Toko Semangat Jaya
          <small class="pull-right">
          </small>
        </h2>
      </div>
      <!-- /.col -->
    </div>
    <!-- info row -->
    <div class="row invoice-info">
      <table style="border: none;">
        <tr>
          <td width="100" style="text-align: left">Tanggal</td>
          <td width="200" style="text-align: left"><?php echo $d_tgl_transaksi; ?></td>
          <td width="200"></td>
          <td width="100" style="text-align: left">Pembayaran</td>
          <td width="200" style="text-align: left"><?php echo $d_tgl_transaksi; ?></td>
        </tr>
        <tr>
          <td width="100" style="text-align: left">Kasir</td>
          <td width="200" style="text-align: left"><?php echo $d_tgl_transaksi; ?></td>
          <td width="200"></td>
           <td width="100" style="text-align: left">Jatuh Tempo</td>
          <td width="200" style="text-align: left"><?php echo $d_tgl_transaksi; ?></td>
        </tr>
        <tr>
          <td width="100" style="text-align: left">Pelanggan</td>
          <td colspan="4" width="200" style="text-align: left"><?php echo $d_tgl_transaksi; ?></td>
        </tr>
      </table>
      <!-- /.col -->
    </div>
    <!-- /.row -->

    
    <!-- /.row -->

    <!-- /.row -->
  </section>
  <!-- /.content -->
</div>
<!-- ./wrapper -->
</body>
</html>
