<?php
function excel_col_to_index($col) {
    $col = strtoupper($col);
    $len = strlen($col);
    $index = 0;
    for ($i = 0; $i < $len; $i++) {
        $index = $index * 26 + (ord($col[$i]) - 64);
    }
    return $index - 1;
}

function read_xlsx($filePath) {
    $zip = new ZipArchive();
    if ($zip->open($filePath) !== true) {
        return false;
    }

    $sharedStrings = [];
    $sharedXML = $zip->getFromName("xl/sharedStrings.xml");
    if ($sharedXML !== false) {
        $sx = simplexml_load_string($sharedXML);
        if ($sx && isset($sx->si)) {
            foreach ($sx->si as $si) {
                $sharedStrings[] = (string)$si->t;
            }
        }
    }

    $sheetXML = $zip->getFromName("xl/worksheets/sheet1.xml");
    if ($sheetXML === false) {
        $zip->close();
        return false;
    }
    $sheet = simplexml_load_string($sheetXML);
    if (!$sheet || !isset($sheet->sheetData->row)) {
        $zip->close();
        return false;
    }

    $rows = [];
    foreach ($sheet->sheetData->row as $row) {
        $rowData = [];
        foreach ($row->c as $c) {
            $cellRef = (string)$c["r"];
            preg_match("/[A-Z]+/", $cellRef, $m);
            $colLetters = isset($m[0]) ? $m[0] : "A";
            $colIndex = excel_col_to_index($colLetters);

            $value = isset($c->v) ? (string)$c->v : "";
            $type = (string)$c["t"];
            if ($type == "s") {
                $value = isset($sharedStrings[(int)$value]) ? $sharedStrings[(int)$value] : "";
            }
            $rowData[$colIndex] = $value;
        }

        if (!empty($rowData)) {
            ksort($rowData);
            $max = max(array_keys($rowData));
            $finalRow = [];
            for ($i = 0; $i <= $max; $i++) {
                $finalRow[] = isset($rowData[$i]) ? $rowData[$i] : "";
            }
            $rows[] = $finalRow;
        }
    }

    $zip->close();
    return $rows;
}
?>
