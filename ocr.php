<?php
$form = 'form_40_ch';
$random = '';

$pdftk = '"C:\Program Files (x86)\PDFtk Server\bin\pdftk.exe"';
$inputPDF  = "C:\\xampp\\htdocs\\zahid\\ocr\\".$form."\\origional.pdf";
$outputPDF = "C:\\xampp\\htdocs\\zahid\\ocr\\".$form."\\filled_".$random.".pdf";
$fdfPath   = "C:\\xampp\\htdocs\\zahid\\ocr\\".$form."\\data_".$random.".fdf";

include ''.$form.'/dummy_data_array.php';

function create_fdf($fields) {
    $fdf = "%FDF-1.2\n%����\n1 0 obj\n<< /FDF << /Fields [\n";

    foreach ($fields as $item) {
        // Extract key and value from the new structure
        $key = $item['key'];
        $value = $item['value'];

        // Escape special characters
        $key   = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $key);
        $value = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);

        // Add field entry
        $fdf .= "<< /T ($key) /V ($value) >>\n";
    }

    $fdf .= "] >>\n>>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF";
    return $fdf;
}


$fdfContent = create_fdf($input);
file_put_contents($fdfPath, $fdfContent);

$output = [];
$returnCode = 0;
exec("$pdftk \"$inputPDF\" fill_form \"$fdfPath\" output \"$outputPDF\"", $output, $returnCode);

unlink($fdfPath);

if ($returnCode !== 0) {
    echo "pdftk failed:\n" . implode("\n", $output);
} else {
    // Set headers for PDF download
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $form . '.pdf"');
    header('Content-Length: ' . filesize($outputPDF));

    // Output the file content
    readfile($outputPDF);

    // Optional: Delete the file if you don't want it stored
    unlink($outputPDF);
    exit;
}

?>
