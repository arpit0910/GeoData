<?php

namespace App\Services;

use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class ThumbnailTextDetector
{
    public function containsUpstox(string $image): bool
    {
        $binary = config('market_data.thumbnail_tesseract') ?: (new ExecutableFinder())->find(
            'tesseract', 'tesseract', PHP_OS_FAMILY === 'Windows' ? [getenv('ProgramFiles').'/Tesseract-OCR'] : []
        );
        // Sparse text mode also looks for isolated words in the corners of a photo.
        $process = new Process([$binary, 'stdin', 'stdout', '-l', 'eng', '--psm', '11'], null, null, $image, 15);
        $process->mustRun();

        return (bool) preg_match('/u\s*p\s*s\s*t\s*[o0]\s*x/i', $process->getOutput());
    }
}
