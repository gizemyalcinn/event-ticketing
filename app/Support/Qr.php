<?php

namespace App\Support;

use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class Qr
{
    /**
     * An inline SVG QR code for a ticket code. SVG needs no image extension (GD) and stays sharp
     * at any size. Dark modules in ink on paper, the quiet zone a scanner needs included.
     */
    public static function svg(string $text): string
    {
        $options = new QROptions([
            'outputType' => QROutputInterface::MARKUP_SVG,
            'outputBase64' => false,
            'addQuietzone' => true,
            'quietzoneSize' => 4, // the QR standard's minimum white border, in modules
            'drawLightModules' => false,
            'svgAddXmlHeader' => false,
            'markupDark' => '#030164',
        ]);

        return (new QRCode($options))->render($text);
    }
}
