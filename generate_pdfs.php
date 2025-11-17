<?php
// Script to generate remaining PDF files

$remaining_files = [
    'Daftar_Peserta_SD_LENTARA_NUSA.pdf' => 'SD LENTERA NUSA',
    'Daftar_Peserta_SMASI_Ulun_Nuha_Medan.pdf' => 'SMASI Ulun Nuha Medan',
    'Daftar_Peserta_SDS_AL_IKHLAS_KONGGO.pdf' => 'SDS AL IKHLAS KONGGO',
    'Daftar_Peserta_SD_santa_Melania_Sarudik.pdf' => 'SD santa Melania Sarudik',
    'Daftar_Peserta_Ypsa.pdf' => 'Ypsa',
    'Daftar_Peserta_SD_Swasta_Ir.Djuanda_Tebing_Tinggi.pdf' => 'SD Swasta Ir.Djuanda Tebing Tinggi',
    'Daftar_Peserta_SMA_ISLAM_ULUNNUHA_MEDAN.pdf' => 'SMA ISLAM ULUNNUHA MEDAN',
    'Daftar_Peserta_SMP_ISLAM_ULUN_NUHA_MEDAN.pdf' => 'SMP ISLAM ULUN NUHA MEDAN',
    'Daftar_Peserta_SMAS_Islam_Ulun_Nuha_Medan.pdf' => 'SMAS Islam Ulun Nuha Medan'
];

$pdf_template = '%PDF-1.4
1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj
2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj
3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 612 792]/Contents 4 0 R>>endobj
4 0 obj<</Length LENGTHHERE>>stream
BT/F1 12 Tf 72 720 Td(Daftar Peserta - SCHOOLNAMEHERE)Tj ET
endstream
endobj
xref
0 5
0000000000 65535 f 
0000000010 00000 n 
0000000053 00000 n 
0000000108 00000 n 
0000000189 00000 n 
trailer<</Size 5/Root 1 0 R>>
startxref
STARTXREFHERE
%%EOF';

foreach ($remaining_files as $filename => $school_name) {
    $content_length = strlen("BT/F1 12 Tf 72 720 Td(Daftar Peserta - $school_name)Tj ET");
    $startxref = 230 + $content_length;
    
    $pdf_content = str_replace('LENGTHHERE', $content_length, $pdf_template);
    $pdf_content = str_replace('SCHOOLNAMEHERE', $school_name, $pdf_content);
    $pdf_content = str_replace('STARTXREFHERE', $startxref, $pdf_content);
    
    file_put_contents("pdf_files/$filename", $pdf_content);
    echo "Created: $filename\n";
}

echo "All PDF files have been created!\n";
?>