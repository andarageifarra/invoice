<?php

namespace App\Support;

class CalibriFontFiles
{
    /**
     * @return array{directory: string, regular: string, bold: string, italic: string, bold_italic: string}|null
     */
    public static function locate(): ?array
    {
        $windowsDirectory = getenv('WINDIR');

        if ($windowsDirectory === false || $windowsDirectory === '') {
            return null;
        }

        $fontDirectory = rtrim($windowsDirectory, '\\/').DIRECTORY_SEPARATOR.'Fonts';
        $fontFiles = [
            'regular' => 'calibri.ttf',
            'bold' => 'calibrib.ttf',
            'italic' => 'calibrii.ttf',
            'bold_italic' => 'calibriz.ttf',
        ];

        foreach ($fontFiles as $fontFile) {
            if (! is_file($fontDirectory.DIRECTORY_SEPARATOR.$fontFile)) {
                return null;
            }
        }

        $fontUriDirectory = 'file://'.str_replace('\\', '/', $fontDirectory);

        return [
            'directory' => $fontDirectory,
            'regular' => $fontUriDirectory.'/calibri.ttf',
            'bold' => $fontUriDirectory.'/calibrib.ttf',
            'italic' => $fontUriDirectory.'/calibrii.ttf',
            'bold_italic' => $fontUriDirectory.'/calibriz.ttf',
        ];
    }
}
