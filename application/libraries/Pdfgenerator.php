<?php
require_once(dirname(__FILE__) . '/dompdf-master/autoload.inc.php');
use Dompdf\Dompdf; 
class Pdfgenerator
{
  public function generate($html = null,$filename = null){
    define('DOMPDF_ENABLE_AUTOLOAD', false);
    //require_once("./vendor/dompdf/dompdf/dompdf_config.inc.php");
 	//include APPPATH.'libraries/dompdf/dompdf_config.inc.php';
 	//include APPPATH.'libraries/dompdf-master/autoload.inc.php';

    $dompdf = new DOMPDF();
    //$dompdf->set_base_path(realpath(APPLICATION_PATH . 'https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css'));
    $dompdf->set_base_path("/assets/admin/assets/css/");

    //$dompdf->set_paper('A4', 'landscape');
    $dompdf->set_paper('A8', 'portrait');
    //$dompdf->set_paper(array(0, 0, 120, 200), 'landscape');

    //$customPaper = array(0,0,567.00,283.80);
    //$customPaper = array(0,0,112.77 , 155.77 );
    //$customPaper = array(0,0,155.77 , 112.77 ); // 58 x 40
    //$customPaper = array(0,0,100.77 , 105 ); // 40  x 25



    //$dompdf->set_paper($customPaper, 'portrait');


    $dompdf->load_html($html);
    $dompdf->render();
    $dompdf->stream($filename.'.pdf',array("Attachment"=>0));
  }
}