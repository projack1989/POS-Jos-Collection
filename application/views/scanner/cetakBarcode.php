<!DOCTYPE html>
<html lang="en">
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
</head>
<body>

<?php
/*
$i = 0;

echo '    <table border = "1">
            <tr>';
foreach($getDataBarcode as $item){
    $s_barcode = $item->s_barcode;
    $i++;
    echo '<td>'.<img style="width: 100px;" src="<?php echo site_url('scanner/set_barcode/.$s_barcode');?>">.'</td>';

    if($i == 4) { // three items in a row. Edit this to get more or less items on a row
        echo '</tr><tr>';
        $i = 0;
    }
}
echo '    </tr>
        </table>';
*/
//https://stackoverflow.com/questions/26076665/echo-php-foreach-loop-result-in-3-column
?>
<?php
$i = 0;

echo '<table border="1"><tr>';
foreach($getDataBarcode as $row){
    $s_barcode = $row->s_barcode;
    $model = $row->model;
    $warna = $row->warna;
    $ukuran = $row->ukuran;
    $i++;
?>
    <td>
        <center><img src="<?php echo site_url('scanner/set_barcode/'.$s_barcode);?>"<center>
        <br>
        <center>
            <font size="1"/><?php echo $model; ?><?php echo $warna; ?> <?php echo $ukuran; ?>
            </font>
        </center>
    </td>
<?php
    if($i == 1) { // three items in a row. Edit this to get more or less items on a row
        echo '</tr><tr>';
        $i = 0;
    }
}
echo '</tr></table>';
?>

</body>
</html>

<script>
 
  window.print();
</script>
