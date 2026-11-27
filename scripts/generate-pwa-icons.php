<?php

/**
 * Generate the PWA icons used by public/manifest.webmanifest.
 *
 * Run with: php scripts/generate-pwa-icons.php
 * Requires the GD extension (enabled in the MAMP PHP build).
 */
$outputDirectory = __DIR__.'/../public/icons';

if (! is_dir($outputDirectory) && ! mkdir($outputDirectory, 0755, true) && ! is_dir($outputDirectory)) {
    fwrite(STDERR, "Unable to create {$outputDirectory}\n");
    exit(1);
}

/**
 * Draw a white shopping bag on a green square and save it as a PNG.
 */
function drawIcon(int $size, string $path, float $padding): void
{
    $scale = 4;
    $dimension = $size * $scale;

    $image = imagecreatetruecolor($dimension, $dimension);

    if ($image === false) {
        throw new RuntimeException('Unable to create the image canvas.');
    }

    $green = imagecolorallocate($image, 20, 83, 45);
    $white = imagecolorallocate($image, 255, 255, 255);

    imagefilledrectangle($image, 0, 0, $dimension, $dimension, $green);
    imageantialias($image, true);

    $left = $padding * $dimension;
    $content = $dimension - (2 * $left);

    $bodyLeft = (int) ($left + (0.18 * $content));
    $bodyRight = (int) ($left + (0.82 * $content));
    $bodyTop = (int) ($left + (0.38 * $content));
    $bodyBottom = (int) ($left + (0.86 * $content));
    $centerX = (int) ($left + (0.5 * $content));

    imagesetthickness($image, (int) max(4, 0.045 * $dimension));
    imagearc(
        $image,
        $centerX,
        $bodyTop,
        (int) (0.34 * $content),
        (int) (0.34 * $content),
        180,
        360,
        $white,
    );

    imagefilledrectangle($image, $bodyLeft, $bodyTop, $bodyRight, $bodyBottom, $white);

    $resized = imagescale($image, $size, $size, IMG_BICUBIC);

    if ($resized === false || imagepng($resized, $path) === false) {
        throw new RuntimeException("Unable to write {$path}.");
    }

    imagedestroy($resized);
    imagedestroy($image);
}

drawIcon(192, $outputDirectory.'/icon-192.png', 0.12);
drawIcon(512, $outputDirectory.'/icon-512.png', 0.12);
drawIcon(512, $outputDirectory.'/icon-maskable-512.png', 0.22);
drawIcon(180, $outputDirectory.'/apple-touch-icon.png', 0.12);

echo "PWA icons generated in public/icons\n";
