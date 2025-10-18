<?php
/* Call this file 'hello-world.php' */
//require __DIR__ . '\third_party/escpos-php-development/autoload.php';
/*
require_once APPPATH.'/third_party/escpos-php-development/autoload.php';
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\Printer;
*/

//require __DIR__ . '/autoload.php';
/*
require_once APPPATH . 'third_party/mike42/escpos-php/autoload.php';
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
*/
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	
	function __construct(){
		parent::__construct();
		/*$this->load->model('mmenu');
		$this->load->model('mmaster');
		$this->load->model('macl');
		$this->load->library('datatables');
		$this->load->helper('dinamis_menu_helper');
		*/
		$this->load->library('template');
		$this->load->library('pdfgenerator');
		//$this->load->library('m_pdf');
		$this->load->library('Dompdf_gen');
		// proteksi untuk cek session
		/*if(! $this->session->userdata('validated')){
            redirect('login');
        }*/
	}
	
	public function index(){
		$data = array();
		$this->template->load('template/template', 'welcome/test', $data);
	}

	public function pdf(){
		$data['users']=array(
			array('firstname'=>'Agung','lastname'=>'Setiawan','email'=>'ag@setiawan.com'),
			array('firstname'=>'Hauril','lastname'=>'Maulida Nisfar','email'=>'hm@setiawan.com'),
			array('firstname'=>'Akhtar','lastname'=>'Setiawan','email'=>'akh@setiawan.com'),
			array('firstname'=>'Gitarja','lastname'=>'Setiawan','email'=>'git@setiawan.com')
		);
 		//print_r($data['users']);die;
	    $html = $this->load->view('welcome/pdf2', $data, true);
	    
	    $this->pdfgenerator->generate($html,'contoh');
	}

	function cetakpdf() {
        //$table = "siswa";
        //$data['data_tbsiswa'] = $this->web_app_model->getAllData($table);
 		$data['users']=array(
			array('firstname'=>'Agung','lastname'=>'Setiawan','email'=>'ag@setiawan.com'),
			array('firstname'=>'Hauril','lastname'=>'Maulida Nisfar','email'=>'hm@setiawan.com'),
			array('firstname'=>'Akhtar','lastname'=>'Setiawan','email'=>'akh@setiawan.com'),
			array('firstname'=>'Gitarja','lastname'=>'Setiawan','email'=>'git@setiawan.com')
		);

        $this->load->view('welcome/pdf5', $data);
        $sumber = $this->load->view('welcome/pdf5', $data, TRUE);
        $html = $sumber;
 
 
        $pdfFilePath = "hasilreport.pdf";
        //lokasi file css yang akan di load
        //$css = "http://localhost/sideJob/SemangatJaya/POS/assets/admin/assets/css/bootstrap.min.css";
        $css = "https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css";
        //$css = "http://localhost/sideJob/SemangatJaya/POS/assets/admin/assets/css/crazy.css";
        /*
        $css ='';
        $css .='file:///var/www/html/sideJob/SemangatJaya/POS/assets/admin/assets/css/bootstrap.min.css';
        $css .='file:///var/www/html/sideJob/SemangatJaya/POS/assets/admin/assets/css/core.css';
        $css .='file:///var/www/html/sideJob/SemangatJaya/POS/assets/admin/assets/css/components.css';
        $css .='file:///var/www/html/sideJob/SemangatJaya/POS/assets/admin/assets/css/icons.css';
        $css .='file:///var/www/html/sideJob/SemangatJaya/POS/assets/admin/assets/css/pages.css';
        $css .='file:///var/www/html/sideJob/SemangatJaya/POS/assets/admin/assets/css/responsive.css';
		*/
        $stylesheet = file_get_contents($css);
 		//print_r($stylesheet);die;
        $pdf = $this->m_pdf->load();
 		//$pdf = $data();
        $pdf->AddPage('L');
        $pdf->WriteHTML($stylesheet, 1);
        $pdf->WriteHTML($html);
        
        $pdf->Output($pdfFilePath, "I");
        exit();
    }

    public function openDrawer(){
		$handle = fopen("PRN", "w"); // note 1 
		fwrite($handle, 'text to printer'); // note 2 
		fwrite($handle, chr(27).chr(112).chr(0).chr(100).chr(250)); // note 3 
		fclose($handle); // note 4 
    }

    public function testPrint(){
		$tmpdir = sys_get_temp_dir();   # ambil direktori temporary untuk simpan file.
		$file =  tempnam($tmpdir, 'ctk');  # nama file temporary yang akan dicetak
		$handle = fopen($file, 'w');
		$condensed = Chr(27) . Chr(33) . Chr(4);
		$bold1 = Chr(27) . Chr(69);
		$bold0 = Chr(27) . Chr(70);
		$initialized = chr(27).chr(64);
		$condensed1 = chr(15);
		$condensed0 = chr(18);
		$Data  = $initialized;
		$Data .= $condensed1;
		$Data .= "==========================\n";
		$Data .= "|     ".$bold1."OFIDZ MAJEZTY".$bold0."      |\n";
		$Data .= "==========================\n";
		$Data .= "Ofidz Majezty is here\n";
		$Data .= "We Love PHP Indonesia\n";
		$Data .= "We Love PHP Indonesia\n";
		$Data .= "We Love PHP Indonesia\n";
		$Data .= "We Love PHP Indonesia\n";
		$Data .= "We Love PHP Indonesia\n";
		$Data .= "--------------------------\n";
		fwrite($handle, $Data);
		fclose($handle);
		//copy($file, "//localhost/xprinter");  # Lakukan cetak
		//copy($file, "//localhost");  # Lakukan cetak
		//unlink($file);
    }

    public function printToPdf(){
    	//load mPDF library
    	$this->load->library('ReceiptPrint');
        $this->load->library('m_pdf');
        //load mPDF library
        
        $d_tgl_transaksi = date('Y-m-d');
        $this->ReceiptPrint->print_test_receipt($d_tgl_transaksi);
        //print_r($no_invoice);die;
        // //now pass the data//
        $data['title'] = "MY PDF TITLE 1.";
        $data['d_tgl_transaksi'] = $d_tgl_transaksi;
        // $this->data['sort']         = $this->input->POST('sort');
        // $this->data['list']         = $this->input->POST('radios');
        // $this->data['ncf']          = $this->report->export_pdf($this->data);
        
        //now pass the data //
        // $html = $this->load->view('report/report_pdf_ncf', $this->data, true); //load the pdf_output.php by passing our data and get all data in $html varriable.
        // $data['pembelian'] = $dataprint; 

	    //$html = $this->load->view('print/penjualan', $data, true);
        $html = $this->load->view('welcome/testPrint', $data, true);
        // die;
        //this the the PDF filename that user will get to download
        $pdfFilePath = "Penjualan-" . time() . "-download.pdf";

        //actually, you can pass mPDF parameter on this load() function
        $pdf = $this->m_pdf->load();
        $pdf->AddPage('P');
        
        //generate the PDF!
        $pdf->WriteHTML($html, 2);

        //offer it to user via browser download! (The PDF won't be saved on your server HDD)
        $pdf->Output();
    }

    public function testPrint2(){
    	
		$connector = new FilePrintConnector("php://stdout");
		$printer = new Printer($connector);
		$printer->text("Hello World!\n");
		$printer->cut();
		$printer->close();
    }

    public function testPrint3(){
		$connector = new NetworkPrintConnector("127.0.0.1", 9100);
		$printer = new Printer($connector);
		try {
			echo"connect";die;
		    // ... Print stuff
		} finally {
			echo"not connect";
		    $printer -> close();
		}
    }

    public function testPrint4(){
		//$this->load->library('escpos');
		try {
		    // Enter the device file for your USB printer here
		    // You can check the tutorial here: https://mike42.me/blog/2015-03-getting-a-usb-receipt-printer-working-on-linux
		    $connector = new FilePrintConnector("/dev/usb/lp1");
			$printer = new Printer($connector);
		    /* Print a "Hello world" receipt" */
		    $width = 520;
		    $printer -> setEmphasis(true);
			$printer -> text("Page width\n");
			$printer -> setEmphasis(false);
			$printer -> setJustification(Printer::JUSTIFY_LEFT);
			$printer -> setPrintWidth($width);
		    //$printer -> text("Hello World! Couldn't print to this printer\n");
		    $printer -> text("Hello World\n");
		    $printer -> cut();
		    /* Close printer */
		    $printer -> close();
		}catch (Exception $e) {
		    echo "Couldn't print to this printer: " . $e -> getMessage() . "\n";
		}
    }

    public function testPrint5(){

		$connector = new FilePrintConnector("/dev/usb/lp1");
		$printer = new Printer($connector);

		/* Print some bold text */
		$printer->setEmphasis(true);
		$printer->text("FOO CORP Ltd.\n");
		$printer->setEmphasis(false);
		$printer->feed();
		$printer->text("Receipt for whatever\n");
		$printer->feed(4);

		/* Bar-code at the end */
		$printer->setJustification(Printer::JUSTIFY_CENTER);
		$printer->barcode("987654321");
		$printer->cut();
		$printer->close();
    }

    public function testPrint6(){
		//$this->load->library('escpos');
		try {
		    // Enter the device file for your USB printer here
		    // You can check the tutorial here: https://mike42.me/blog/2015-03-getting-a-usb-receipt-printer-working-on-linux
		    $connector = new FilePrintConnector("/dev/usb/lp1");
			$printer = new Printer($connector);
		    /* Print a "Hello world" receipt" */
		    $printer = new Printer($connector);
		    
		    /* Print some bold text */
			$printer -> text("Hello World!\n");

		    $printer -> cut();
		    /* Close printer */
		    $printer -> close();
		}catch (Exception $e) {
		    echo "Couldn't print to this printer: " . $e -> getMessage() . "\n";
		}
    }

    public function testPrint7(){
    	//$connector = new FilePrintConnector("php://stdout");
    	$connector = new FilePrintConnector("/dev/usb/lp1");
		$printer = new Printer($connector);

		/* Initialize */
		$printer -> initialize();

		/* Text */
		$printer -> text("Hello world\n");
		$printer -> cut();

		/* Line feeds */
		$printer -> text("ABC");
		$printer -> feed(7);
		$printer -> text("DEF");
		$printer -> feedReverse(3);
		$printer -> text("GHI");
		$printer -> feed();
		$printer -> cut();

		/* Font modes */
		$modes = array(
		    Printer::MODE_FONT_B,
		    Printer::MODE_EMPHASIZED,
		    Printer::MODE_DOUBLE_HEIGHT,
		    Printer::MODE_DOUBLE_WIDTH,
		    Printer::MODE_UNDERLINE);
		for ($i = 0; $i < pow(2, count($modes)); $i++) {
		    $bits = str_pad(decbin($i), count($modes), "0", STR_PAD_LEFT);
		    $mode = 0;
		    for ($j = 0; $j < strlen($bits); $j++) {
		        if (substr($bits, $j, 1) == "1") {
		            $mode |= $modes[$j];
		        }
		    }
		    $printer -> selectPrintMode($mode);
		    $printer -> text("ABCDEFGHIJabcdefghijk\n");
		}
		$printer -> selectPrintMode(); // Reset
		$printer -> cut();

		/* Underline */
		for ($i = 0; $i < 3; $i++) {
		    $printer -> setUnderline($i);
		    $printer -> text("The quick brown fox jumps over the lazy dog\n");
		}
		$printer -> setUnderline(0); // Reset
		$printer -> cut();

		/* Cuts */
		$printer -> text("Partial cut\n(not available on all printers)\n");
		$printer -> cut(Printer::CUT_PARTIAL);
		$printer -> text("Full cut\n");
		$printer -> cut(Printer::CUT_FULL);

		/* Emphasis */
		for ($i = 0; $i < 2; $i++) {
		    $printer -> setEmphasis($i == 1);
		    $printer -> text("The quick brown fox jumps over the lazy dog\n");
		}
		$printer -> setEmphasis(false); // Reset
		$printer -> cut();

		/* Double-strike (looks basically the same as emphasis) */
		for ($i = 0; $i < 2; $i++) {
		    $printer -> setDoubleStrike($i == 1);
		    $printer -> text("The quick brown fox jumps over the lazy dog\n");
		}
		$printer -> setDoubleStrike(false);
		$printer -> cut();

		/* Fonts (many printers do not have a 'Font C') */
		$fonts = array(
		    Printer::FONT_A,
		    Printer::FONT_B,
		    Printer::FONT_C);
		for ($i = 0; $i < count($fonts); $i++) {
		    $printer -> setFont($fonts[$i]);
		    $printer -> text("The quick brown fox jumps over the lazy dog\n");
		}
		$printer -> setFont(); // Reset
		$printer -> cut();

		/* Justification */
		$justification = array(
		    Printer::JUSTIFY_LEFT,
		    Printer::JUSTIFY_CENTER,
		    Printer::JUSTIFY_RIGHT);
		for ($i = 0; $i < count($justification); $i++) {
		    $printer -> setJustification($justification[$i]);
		    $printer -> text("A man a plan a canal panama\n");
		}
		$printer -> setJustification(); // Reset
		$printer -> cut();

		/* Barcodes - see barcode.php for more detail */
		$printer -> setBarcodeHeight(80);
		$printer->setBarcodeTextPosition(Printer::BARCODE_TEXT_BELOW);
		$printer -> barcode("9876");
		$printer -> feed();
		$printer -> cut();

		/* Graphics - this demo will not work on some non-Epson printers */
		try {
		    $logo = EscposImage::load("resources/escpos-php.png", false);
		    $imgModes = array(
		        Printer::IMG_DEFAULT,
		        Printer::IMG_DOUBLE_WIDTH,
		        Printer::IMG_DOUBLE_HEIGHT,
		        Printer::IMG_DOUBLE_WIDTH | Printer::IMG_DOUBLE_HEIGHT
		    );
		    foreach ($imgModes as $mode) {
		        $printer -> graphics($logo, $mode);
		    }
		} catch (Exception $e) {
		    /* Images not supported on your PHP, or image file not found */
		    $printer -> text($e -> getMessage() . "\n");
		}
		$printer -> cut();

		/* Bit image */
		try {
		    $logo = EscposImage::load("resources/escpos-php.png", false);
		    $imgModes = array(
		        Printer::IMG_DEFAULT,
		        Printer::IMG_DOUBLE_WIDTH,
		        Printer::IMG_DOUBLE_HEIGHT,
		        Printer::IMG_DOUBLE_WIDTH | Printer::IMG_DOUBLE_HEIGHT
		    );
		    foreach ($imgModes as $mode) {
		        $printer -> bitImage($logo, $mode);
		    }
		} catch (Exception $e) {
		    /* Images not supported on your PHP, or image file not found */
		    $printer -> text($e -> getMessage() . "\n");
		}
		$printer -> cut();

		/* QR Code - see also the more in-depth demo at qr-code.php */
		$testStr = "Testing 123";
		$models = array(
		    Printer::QR_MODEL_1 => "QR Model 1",
		    Printer::QR_MODEL_2 => "QR Model 2 (default)",
		    Printer::QR_MICRO => "Micro QR code\n(not supported on all printers)");
		foreach ($models as $model => $name) {
		    $printer -> qrCode($testStr, Printer::QR_ECLEVEL_L, 3, $model);
		    $printer -> text("$name\n");
		    $printer -> feed();
		}
		$printer -> cut();

		/* Pulse */
		$printer -> pulse();

		/* Always close the printer! On some PrintConnectors, no actual
		 * data is sent until the printer is closed. */
		$printer -> close();
    }

    public function testPrint8(){
    	$connector = new FilePrintConnector("/dev/usb/lp1");
    	$printer = new Printer($connector);

		/*
		 * Due to its complxity, escpos-php does not support HTML input. To print HTML,
		 * either convert it to calls on the Printer() object, or rasterise the page with
		 * wkhtmltopdf, an external package which is designed to handle HTML efficiently.
		 *
		 * This example is provided to get you started: On Debian, first run-
		 * 
		 * sudo apt-get install wkhtmltopdf xvfb
		 *
		 * Note: Depending on the height of your pages, it is suggested that you chop it
		 * into smaller sections, as printers simply don't have the buffer capacity for
		 * very large images.
		 *
		 * As always, you can trade off quality for capacity by halving the width
		 * (550 -> 225 below) and printing w/ Escpos::IMG_DOUBLE_WIDTH | Escpos::IMG_DOUBLE_HEIGHT
		 */
		try {
		    /* Set up command */
		    $source = __DIR__ . "/resources/document.html";
		    $width = 550;
		    $dest = tempnam(sys_get_temp_dir(), 'escpos') . ".png";
		    $command = sprintf(
		        "xvfb-run wkhtmltoimage -n -q --width %s %s %s",
		        escapeshellarg($width),
		        escapeshellarg($source),
		        escapeshellarg($dest)
		    );

		    /* Test for dependencies */
		    foreach (array("xvfb-run", "wkhtmltoimage") as $cmd) {
		        $testCmd = sprintf("which %s", escapeshellarg($cmd));
		        exec($testCmd, $testOut, $testStatus);
		        if ($testStatus != 0) {
		            throw new Exception("You require $cmd but it could not be found");
		        }
		    }

		    
		    /* Run wkhtmltoimage */
		    $descriptors = array(
		            1 => array("pipe", "w"),
		            2 => array("pipe", "w"),
		    );
		    $process = proc_open($command, $descriptors, $fd);
		    if (is_resource($process)) {
		        /* Read stdout */
		        $outputStr = stream_get_contents($fd[1]);
		        fclose($fd[1]);
		        /* Read stderr */
		        $errorStr = stream_get_contents($fd[2]);
		        fclose($fd[2]);
		        /* Finish up */
		        $retval = proc_close($process);
		        if ($retval != 0) {
		            throw new Exception("Command $cmd failed: $outputStr $errorStr");
		        }
		    } else {
		        throw new Exception("Command '$cmd' failed to start.");
		    }

		    /* Load up the image */
		    try {
		        $img = EscposImage::load($dest);
		    } catch (Exception $e) {
		        unlink($dest);
		        throw $e;
		    }
		    unlink($dest);

		    /* Print it */
		    $printer -> bitImage($img); // bitImage() seems to allow larger images than graphics() on the TM-T20. bitImageColumnFormat() is another option.
		    $printer -> cut();
		} catch (Exception $e) {
		    echo $e -> getMessage();
		} finally {
		    $printer -> close();
		}
    }

    public function testPrint9(){
    	$connector = new FilePrintConnector("/dev/usb/lp1");
    	$printer = new Printer($connector);
    	/* Stuff around with left margin */
		$printer -> setEmphasis(true);
		$printer -> text("Left margin\n");
		$printer -> setEmphasis(false);
		$printer -> text("Default left\n");
		foreach(array(1, 2, 4, 8, 16, 32, 64, 128, 256, 512) as $margin) {
		    $printer -> setPrintLeftMargin($margin);
		    $printer -> text("left margin $margin\n");
		}
		/* Reset left */
		$printer -> setPrintLeftMargin(0);

		/* Stuff around with page width */
		$printer -> setEmphasis(true);
		$printer -> text("Page width\n");
		$printer -> setEmphasis(false);
		$printer -> setJustification(Printer::JUSTIFY_RIGHT);
		$printer -> text("Default width\n");
		foreach(array(512, 256, 128, 64) as $width) {
		    $printer -> setPrintWidth($width);
		    $printer -> text("page width $width\n");
		}

		/* Printer shutdown */
		$printer -> cut();
		$printer -> close();
    }

    public function testPrint10(){
    	// GLobal Variable
    	$tanggal = date('d-m-Y');
    	$Cashier = "Jojon";

    	$connector = new FilePrintConnector("/dev/usb/lp1");
    	$printer = new Printer($connector);	

    	
		/* Stuff around with page width */
		$printer -> setEmphasis(true);

		/* Justification */
		/* Font modes */
		$modes = Printer::MODE_FONT_B;
		$printer -> selectPrintMode($modes);
		$justification = Printer::JUSTIFY_CENTER;
		$printer -> setJustification($justification);
		$printer -> text("Toko Semangat Jaya\n");
		$printer -> text("Jalan Ciputat Raya No. 45\n");
		$printer -> setJustification();

		$printer -> text("\n\n");
		$printer -> text("Tanggal ".$tanggal);
		$printer -> text("\n");
		$printer -> text("Cashier ".$Cashier);
		$printer -> text("\n");

		$justification = Printer::JUSTIFY_RIGHT;
		$printer -> setJustification($justification);
		$printer -> text("----------------------------------------\n");
		$printer -> text("1 Kertas A4		50000\n");
		$printer -> text("10 Pensil			35000\n");
		$printer -> text("----------------------------------------\n");
		$printer -> setJustification();
		
		$printer -> text("Total Item 2\n");
		$printer -> text("Total Disc\n");
		$printer -> text("Total Belanja Rp 85000\n");
		$printer -> text("Total Bayar Rp 100000\n");
		$printer -> text("Kembalian Rp 15000\n");

		$printer -> text("----------------------------------------\n");
		$printer -> text("\n");

		$justification = Printer::JUSTIFY_CENTER;
		$printer -> setJustification($justification);
		$printer -> text("Terima Kasih\n");
		$printer -> text("Atas Kunjungan Anda\n");
		$printer -> setJustification();

		$printer -> setEmphasis(false);
		
		/* Printer shutdown */
		$printer -> cut();
		$printer -> close();
    }

    public function testPrint11(){
    	$connector = new FilePrintConnector("/dev/usb/lp1");
    	$printer = new Printer($connector);	

    	/* Information for the receipt */
		$items = array(
		    new item("Example item #1", "4.00"),
		    new item("Another thing", "3.50"),
		    new item("Something else", "1.00"),
		    new item("A final item", "4.45"),
		);

		/* Items */
		$printer -> setJustification(Printer::JUSTIFY_LEFT);
		$printer -> setEmphasis(true);
		$printer -> text(new item('', '$'));
		$printer -> setEmphasis(false);
		foreach ($items as $item) {
		    $printer -> text($item);
		}

		/* Printer shutdown */
		$printer -> cut();
		$printer -> close();
    }


    public function testPrint12(){
		//$this->load->library('escpos');
		try {
		    // Enter the device file for your USB printer here
		    // You can check the tutorial here: https://mike42.me/blog/2015-03-getting-a-usb-receipt-printer-working-on-linux
		    $connector = new FilePrintConnector("/dev/usb/lp1");
			$printer = new Printer($connector);
		    /* Print a "Hello world" receipt" */
		    $printer -> setEmphasis(true);
			$printer -> text("Line spacing\n");
			$printer -> setEmphasis(false);
			foreach(array(16, 32, 64, 128, 255) as $spacing) {
			    $printer -> setLineSpacing($spacing);
			    $printer -> text("Spacing $spacing: The quick brown fox jumps over the lazy dog. The quick brown fox jumps over the lazy dog.\n");
			}
			$printer -> setLineSpacing(); // Back to default
		    $printer -> cut();
		    /* Close printer */
		    $printer -> close();
		}catch (Exception $e) {
		    echo "Couldn't print to this printer: " . $e -> getMessage() . "\n";
		}
    }

    public function testPrint13(){
		//$this->load->library('escpos');
		try {
		    // Enter the device file for your USB printer here
		    // You can check the tutorial here: https://mike42.me/blog/2015-03-getting-a-usb-receipt-printer-working-on-linux
		    $connector = new FilePrintConnector("/dev/usb/lp1");
			$printer = new Printer($connector);
		    /* Print a "Hello world" receipt" */
		    $printer -> setEmphasis(true);
			$printer -> text("Line spacing\n");
			$printer -> setEmphasis(false);
			foreach (array(512, 256, 128, 64) as $width) {
			    $printer->setPrintWidth($width);
			    $printer->text("page width {$width}\n");
			}
			/* Reset left */
			$printer->setPrintWidth(0);
		    $printer -> cut();
		    /* Close printer */
		    $printer -> close();
		}catch (Exception $e) {
		    echo "Couldn't print to this printer: " . $e -> getMessage() . "\n";
		}
    }

	public function laporan_pdf(){

		$data = array(
			"dataku" => array(
				"nama" => "Petani Kode",
				"url" => "http://petanikode.com"
			)
		);
	
		//$this->load->library('pdf');
	
		$this->pdf->setPaper('A4', 'potrait');
		$this->pdf->filename = "laporan-petanikode.pdf";
		$this->pdf->load_view('laporan_pdf', $data);
	}

	

}
