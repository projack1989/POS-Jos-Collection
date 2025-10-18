<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>

<div class="container-fluid">
  <h1>Hello World!</h1>
  <p>Resize the browser window to see the effect.</p>
  <p>The columns will automatically stack on top of each other when the screen is less than 768px wide.</p>
  <div class="row">
    <div class="col-sm-4" style="background-color:lavender;">.col-sm-4</div>
    <div class="col-sm-4" style="background-color:lavenderblush;">.col-sm-4</div>
    <div class="col-sm-4" style="background-color:lavender;">.col-sm-4</div>
  </div>
</div>

<?php
$items = array(
	"abc",
	"abc",
	"abc",
	"abc",
	"abc",

	"abc",
	"abc",
	"abc",
	"abc",
	"abc",

	"abc",
	"abc",
	"abc"
);
$i = 0;

echo '    <table border = "1">
            <tr>';
foreach($items as $item){
    $i++;
    echo '<td>'.$item.'</td>';

    if($i == 4) { // three items in a row. Edit this to get more or less items on a row
        echo '</tr><tr>';
        $i = 0;
    }
}
echo '    </tr>
        </table>';
//https://stackoverflow.com/questions/26076665/echo-php-foreach-loop-result-in-3-column

<img src="<?php echo base_url().'assets/barcode/'.$barcode; ?>" alt="">
?>

</body>
</html>


<script>
		window.print();
	</script>
