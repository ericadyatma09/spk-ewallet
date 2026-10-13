<?php

namespace App\Services;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class ExcelWorkbookReader
{
    public function rows(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Berkas Excel tidak dapat dibuka.');
        }

        $shared = [];
        if (($xml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $root = simplexml_load_string($xml);
            foreach ($root->si as $item) {
                $shared[] = implode('', array_map('strval', $item->xpath('.//*[local-name()="t"]') ?: []));
            }
        }
        $workbook = simplexml_load_string($zip->getFromName('xl/workbook.xml'));
        $rels = simplexml_load_string($zip->getFromName('xl/_rels/workbook.xml.rels'));
        $sheet = $workbook->sheets->sheet[0] ?? null;
        if (!$sheet) { $zip->close(); throw new RuntimeException('Berkas tidak memiliki sheet.'); }
        $rid = (string) $sheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
        $target = null;
        foreach ($rels->Relationship as $rel) if ((string) $rel['Id'] === $rid) $target = (string) $rel['Target'];
        $name = 'xl/' . ltrim((string) $target, '/');
        if (($xml = $zip->getFromName($name)) === false) { $zip->close(); throw new RuntimeException('Sheet respons tidak ditemukan.'); }
        $root = simplexml_load_string($xml);
        $rows = [];
        foreach ($root->sheetData->row as $row) {
            $cells = [];
            foreach ($row->c as $cell) {
                preg_match('/^([A-Z]+)/', (string) $cell['r'], $match);
                $column = 0;
                foreach (str_split($match[1] ?? '') as $letter) $column = $column * 26 + ord($letter) - 64;
                $value = (string) ($cell->v ?? '');
                if ((string) $cell['t'] === 's') $value = $shared[(int) $value] ?? '';
                elseif ((string) $cell['t'] === 'inlineStr') $value = implode('', array_map('strval', $cell->xpath('.//*[local-name()="t"]') ?: []));
                $cells[$column - 1] = $value;
            }
            if ($cells) { ksort($cells); $rows[] = array_replace(array_fill(0, max(array_keys($cells)) + 1, ''), $cells); }
        }
        $zip->close();
        return $rows;
    }
}
