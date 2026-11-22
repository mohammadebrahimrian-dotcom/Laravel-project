<?php

namespace App\Support;

class SimplePdf
{
    /**
     * @param  list<string>  $lines
     */
    public static function fromLines(array $lines): string
    {
        $wrapped = [];
        foreach ($lines as $line) {
            $line = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $line) ?: '';
            foreach (explode("\n", wordwrap($line, 95, "\n", true)) as $part) {
                $wrapped[] = $part;
            }
        }

        $pageLines = array_chunk($wrapped ?: ['AWCC Report'], 42);
        $pageCount = count($pageLines);
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>',
        ];
        $pageReferences = [];

        foreach ($pageLines as $index => $lines) {
            $pageObject = 4 + ($index * 2);
            $contentObject = $pageObject + 1;
            $pageReferences[] = "{$pageObject} 0 R";
            $lines[] = 'Page '.($index + 1).' of '.$pageCount;

            $stream = "BT\n/F1 9 Tf\n35 760 Td\n";
            foreach ($lines as $line) {
                $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
                $stream .= "({$escaped}) Tj\n0 -16 Td\n";
            }
            $stream .= "ET\n";

            $objects[$pageObject] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 3 0 R >> >> /Contents {$contentObject} 0 R >>";
            $objects[$contentObject] = '<< /Length '.strlen($stream)." >>\nstream\n{$stream}endstream";
        }

        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $pageReferences).'] /Count '.count($pageReferences).' >>';
        ksort($objects);

        $document = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $number => $object) {
            $offsets[$number] = strlen($document);
            $document .= "{$number} 0 obj\n{$object}\nendobj\n";
        }

        $xrefOffset = strlen($document);
        $document .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        for ($number = 1; $number <= count($objects); $number++) {
            $document .= sprintf("%010d 00000 n \n", $offsets[$number]);
        }
        $document .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $document;
    }
}
