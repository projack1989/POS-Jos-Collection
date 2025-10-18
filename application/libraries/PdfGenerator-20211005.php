<?php
 
class PdfGenerator
{
  public function generate($html,$filename)
  {
    define('DOMPDF_ENABLE_AUTOLOAD', false);
    require_once("./vendor/dompdf/dompdf/dompdf_config.inc.php");
    //require_once("./dompdf/dompdf_config.inc.php");
 
    $dompdf = new DOMPDF();

    $paper_size = 'legal';
    $orientation = 'potrait';

    $dompdf->set_paper($paper_size,$orientation);
    //convert to PDF
    $dompdf->load_html($html);
    $dompdf->render();
    $dompdf->stream($filename.'.pdf',array("Attachment"=>0));
  }
}