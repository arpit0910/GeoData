<?php

namespace App\Services\TechnologyNews;

use App\Models\NewsArticle;
use App\Support\TlsCaBundle;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ThumbnailGenerator
{
    public function generate(NewsArticle $article): array
    {
        $generated = $this->generateFor((string) $article->ai_title, (string) $article->ai_summary, 'technology');
        $path = 'technology-news/thumbnails/'.$article->id.'/'.bin2hex(random_bytes(12)).'.jpg';
        if (! Storage::disk('public')->put($path, $generated['bytes'], ['visibility' => 'public'])) {
            throw new RuntimeException('Generated thumbnail could not be stored.');
        }

        unset($generated['bytes']);

        return ['path' => $path] + $generated;
    }

    public function generateFor(string $title, string $summary, string $subject = 'news'): array
    {
        $settings = (array) config('services.nvidia');
        $key = trim((string) ($settings['api_key'] ?? ''));
        $endpoint = (string) ($settings['image_endpoint'] ?? '');
        if ($key === '' || $endpoint === '') {
            throw new RuntimeException('NVIDIA image generation is not configured.');
        }

        $title = trim($title);
        $summary = trim($summary);
        if ($title === '' || $summary === '') {
            throw new RuntimeException('A non-empty article title and summary are required.');
        }

        $prompt = 'Create a polished 16:9 editorial illustration for this '.$subject.' article. '
            .'Use a clear visual metaphor for the reported subject and a contemporary, credible technology-news art direction. '
            .'Do not depict a specific person or claim a scene is documentary evidence. Do not include any text, letters, numbers, '
            .'logos, trademarks, charts with values, signatures, or watermarks. Article title: '
            .mb_substr($title, 0, 240).'. Article summary: '.mb_substr($summary, 0, 500).'.';

        $response = Http::withToken($key)
            ->acceptJson()
            ->connectTimeout(8)
            ->timeout(max(30, min(120, (int) ($settings['image_timeout'] ?? 90))))
            ->withOptions(['verify' => TlsCaBundle::resolve($settings['ca_bundle'] ?? null)])
            ->post($endpoint, ['prompt' => $prompt, 'width' => 1280, 'height' => 720, 'steps' => 28]);

        if (! $response->successful()) {
            throw new RuntimeException('NVIDIA image generation returned HTTP '.$response->status().'.');
        }

        $artifact = $response->json('artifacts.0');
        if (! is_array($artifact) || ($artifact['finishReason'] ?? null) !== 'SUCCESS'
            || ! is_string($artifact['base64'] ?? null)) {
            throw new RuntimeException('NVIDIA image generation returned no successful image.');
        }

        $bytes = base64_decode($artifact['base64'], true);
        $image = is_string($bytes) ? @getimagesizefromstring($bytes) : false;
        if (! is_string($bytes) || strlen($bytes) > 5 * 1024 * 1024 || ! is_array($image)
            || ($image['mime'] ?? null) !== 'image/jpeg' || ($image[0] ?? 0) < 512 || ($image[1] ?? 0) < 256) {
            throw new RuntimeException('NVIDIA image generation returned an invalid JPEG.');
        }

        return ['bytes' => $bytes, 'model' => (string) ($settings['image_model'] ?? 'black-forest-labs/flux-3-image-klein')];
    }
}
