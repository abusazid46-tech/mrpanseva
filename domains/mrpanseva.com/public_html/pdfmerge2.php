<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merge PDF Files Automatically</title>
    <!-- PDF-lib library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.min.js"></script>
    <style>
        .loader {
            display: none;
            position: fixed;
            z-index: 9999;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.7);
            text-align: center;
            padding-top: 20%;
        }
    </style>
</head>
<body>
    <div class="loader" id="loader">
        <img src="dist/img/loadergif.gif" style="width: 20%;" alt="Loader">
        <p>Loading...</p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            <?php
            // PHP code to fetch URLs from database and prepare for JavaScript
            if (isset($_REQUEST['order_id'])) {
                require_once('includes/config.php');
                
                $data_id = filter_var($_REQUEST['order_id'], FILTER_SANITIZE_NUMBER_INT);
                $re = '/[^a-zA-Z0-9]+/m';
                $subst = "";
                $data_id = preg_replace($re, $subst, $data_id);
                $stmt = $conn->prepare("SELECT `form_pdf`,`ack_pdf`,`ack_no`,`id` FROM nsdlpancard WHERE order_id = ?");
                $stmt->execute([$data_id]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($row['id'] != '') {
                    $file_name = $row['ack_no'] . '.pdf';
                    

                  if($row['ack_pdf'] && $row['form_pdf']){
                    // Echo JavaScript code to define URLs
                    echo "const url1 = '".$row['ack_pdf']."';";
                    echo "const url2 = '".$row['form_pdf']."';";
                }else{
                    ?>
                    alert("One pdf file missing");
                <?php    
                }
              }      
            }
            ?>

            try {
                const loader = document.getElementById('loader');
                loader.style.display = 'block'; // Show loader

                // Fetch PDF files
                const pdf1 = await fetchAndLoadPDF(url1);
                const pdf2 = await fetchAndLoadPDF(url2);

                // Merge PDF files
                const mergedPdf = await mergePDFDocuments(pdf1, pdf2);

                // Save merged PDF
                const pdfBytes = await mergedPdf.save();

                // Send the merged PDF to server using fetch (assuming index.php processes the PDF)
                const formData = new FormData();
                const blob = new Blob([pdfBytes], { type: 'application/pdf' });
                formData.append('merged_pdf', blob, '<?php echo $file_name; ?>');

                const response = await fetch('index.php', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error('Failed to upload merged PDF.');
                }
                  
                document.write('Merged PDF uploaded successfully - <?php echo $row['ack_no']; ?>');
                setTimeout(function(){ window.close(); },500)
                
                // Update localStorage
                updateLocalStorage('row-<?php echo $data_id; ?>', 'Success');

                // Optionally, you can download the merged PDF locally as well
                download(pdfBytes, '<?php echo $file_name; ?>', 'application/pdf');
            } catch (error) {
                console.error('Error merging or uploading PDFs:', error);
                document.write('Error merging or uploading PDFs: <?php echo $row['ack_no']; ?>');
                // Update localStorage
                updateLocalStorage('row-<?php echo $data_id; ?>', 'Pending');
            } finally {
                loader.style.display = 'none'; // Hide loader
                // Update merge status in the table
                updateMergeStatus('row-<?php echo $data_id; ?>');
            }
        });

        async function fetchAndLoadPDF(url) {
            const response = await fetch(url);
            if (!response.ok) {
                throw new Error(`Failed to fetch PDF from ${url}`);
            }
            const arrayBuffer = await response.arrayBuffer();
            return await PDFLib.PDFDocument.load(arrayBuffer);
        }

        async function mergePDFDocuments(pdf1, pdf2) {
            const mergedPdf = await PDFLib.PDFDocument.create();

            const copiedPages1 = await mergedPdf.copyPages(pdf1, pdf1.getPageIndices());
            copiedPages1.forEach(page => mergedPdf.addPage(page));

            const copiedPages2 = await mergedPdf.copyPages(pdf2, pdf2.getPageIndices());
            copiedPages2.forEach(page => mergedPdf.addPage(page));

            return mergedPdf;
        }

        function download(data, fileName, mimeType) {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([data], { type: mimeType }));
            a.setAttribute('download', fileName);
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }

        function updateLocalStorage(rowId, status) {
            const now = new Date();
            const data = {
                status: status,
                timestamp: now.getTime()
            };
            localStorage.setItem(rowId, JSON.stringify(data));
        }

        function updateMergeStatus(rowId) {
            const data = JSON.parse(localStorage.getItem(rowId));
            if (data) {
                const now = new Date();
                const oneDay = 24 * 60 * 60 * 1000;
                if (now.getTime() - data.timestamp > oneDay) {
                    // Data is older than 24 hours, remove it
                    localStorage.removeItem(rowId);
                    document.querySelector(`#${rowId} .merge-status`).textContent = 'Pending';
                }
            }
        }

        // Call updateMergeStatus for each row on page load
        document.querySelectorAll('.merge-status').forEach(cell => {
            const rowId = cell.closest('tr').id;
            updateMergeStatus(rowId);
        });
    </script>
</body>
</html>