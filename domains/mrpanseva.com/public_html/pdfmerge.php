<?php
include('mmerge/vendor/autoload.php');
// Initialize the PDFMerger object
$pdf = new \Jurosh\PDFMerge\PDFMerger;

if(isset($_REQUEST['pdf_merge'])){
require_once('includes/config.php');	
$data_id = filter_var($_REQUEST['order_id'],FILTER_SANITIZE_NUMBER_INT );	
$stmt = $conn->prepare("select `id`,`ack_pdf`,`form_pdf`,`ack_no` from nsdlpancard WHERE order_id = ? ");
$stmt->execute([$data_id]);
$row=$stmt->fetch();
if($row['id']!=''){	

   $file_name = $row['ack_no'].'.pdf';

  $ack_pdf_path = $mw_data['root_directory_path'] . urldecode(basename($row['ack_pdf']));
  $form_pdf_path = $mw_data['root_directory_path'] . urldecode(basename($row['form_pdf']));

if (!file_exists($ack_pdf_path) || !file_exists($form_pdf_path)) {
    die('One or both PDF files do not exist.');
}

// Add the PDFs to be merged
$pdf->addPDF($ack_pdf_path, 'all')
    ->addPDF($form_pdf_path, 'all');

// Merge the PDFs and prompt download in the browser
$pdf->merge('browser', $file_name);

}else{
echo '
<h2>Data Invalid</h2>';	
}
}
?>

