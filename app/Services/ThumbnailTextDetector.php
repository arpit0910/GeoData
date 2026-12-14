<?php

namespace App\Services;

use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class ThumbnailTextDetector
{
    private function binary(): ?string
    {
        return config('market_data.thumbnail_tesseract') ?: (new ExecutableFinder())->find(
            'tesseract', null, PHP_OS_FAMILY === 'Windows' ? [getenv('ProgramFiles').'/Tesseract-OCR'] : []
        );
    }

    public function isAvailable(): bool
    {
        $binary = $this->binary();
        return $binary !== null && is_file($binary) && is_executable($binary);
    }

    public function containsUpstox(string $image): bool
    {
        $binary = $this->binary();
        if (! $binary) {
            throw new \RuntimeException('Thumbnail text detection is unavailable.');
        }
        // Sparse text mode also looks for isolated words in the corners of a photo.
        $process = new Process([$binary, 'stdin', 'stdout', '-l', 'eng', '--psm', '11'], null, null, $image, 15);
        $process->mustRun();

        return (bool) preg_match('/u\s*p\s*s\s*t\s*[o0]\s*x/i', $process->getOutput());
    }
}
