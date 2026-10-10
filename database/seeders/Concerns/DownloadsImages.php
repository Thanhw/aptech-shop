<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait DownloadsImages
{
    /**
     * Tải 1 ảnh từ picsum về storage, trả về path tương đối.
     *
     * @param string $dir        thư mục con, vd "categories/5"
     * @param string $seed       seed để ảnh khác nhau
     * @param int    $width
     * @param int    $height
     * @param string $fallbackText  text vẽ nếu fallback GD
     * @return string  path lưu trong DB, vd "categories/5/image.jpg"
     */
    protected function downloadImage(
        string $dir,
        string $seed,
        int $width = 800,
        int $height = 800,
        string $fallbackText = 'Image'
    ): string {
        $filename = rtrim($dir, '/') . '/' . Str::slug($seed) . '-' . Str::random(6) . '.jpg';
        $fullPath = Storage::disk('public')->path($filename);
        Storage::disk('public')->makeDirectory(dirname($filename));

        $url = "https://picsum.photos/seed/" . urlencode($seed) . "/{$width}/{$height}";

        // Cách 1: HTTP download
        try {
            $resp = Http::timeout(20)->withOptions(['verify' => false])->get($url);
            if ($resp->successful() && strlen($resp->body()) > 1000) {
                Storage::disk('public')->put($filename, $resp->body());
                return $filename;
            }
        } catch (\Throwable $e) {
            // rơi xuống fallback
        }

        // Cách 2: GD fallback
        if (function_exists('imagecreatetruecolor')) {
            $this->makePlaceholder($fullPath, $fallbackText, $width, $height);
        }

        return $filename;
    }

    /**
     * Tải nhiều ảnh song song — nhanh hơn nhiều.
     *
     * @param array $specs  [ ['dir'=>'...','seed'=>'...','w'=>800,'h'=>800,'text'=>'...'], ... ]
     * @return array  [path1, path2, ...] theo đúng thứ tự specs
     */
    protected function downloadImagesBatch(array $specs): array
    {
        $urls = [];
        foreach ($specs as $i => $s) {
            $urls[$i] = "https://picsum.photos/seed/" . urlencode($s['seed']) . "/{$s['w']}/{$s['h']}";
        }

        $responses = [];
        try {
            $responses = Http::pool(function ($pool) use ($urls) {
                foreach ($urls as $i => $url) {
                    $pool->as((string) $i)->timeout(25)->withOptions(['verify' => false])->get($url);
                }
            });
        } catch (\Throwable $e) {
            $responses = [];
        }

        $paths = [];
        foreach ($specs as $i => $s) {
            $filename = rtrim($s['dir'], '/') . '/' . Str::slug($s['seed']) . '-' . Str::random(6) . '.jpg';
            $fullPath = Storage::disk('public')->path($filename);
            Storage::disk('public')->makeDirectory(dirname($filename));

            $resp = $responses[$i] ?? null;
            $ok = false;
            if ($resp && $resp->successful() && strlen($resp->body()) > 1000) {
                Storage::disk('public')->put($filename, $resp->body());
                $ok = true;
            }
            if (! $ok && function_exists('imagecreatetruecolor')) {
                $this->makePlaceholder($fullPath, $s['text'] ?? 'Image', $s['w'], $s['h']);
            }

            $paths[$i] = $filename;
        }

        return $paths;
    }

    protected function makePlaceholder(string $path, string $text, int $w, int $h): void
    {
        @mkdir(dirname($path), 0775, true);
        $img = imagecreatetruecolor($w, $h);
        $colors = [[74,144,226],[208,2,27],[245,166,35],[39,174,96],[155,89,182],[230,126,34]];
        $c = $colors[abs(crc32($text)) % count($colors)];
        $bg = imagecolorallocate($img, $c[0], $c[1], $c[2]);
        $white = imagecolorallocate($img, 255, 255, 255);
        imagefill($img, 0, 0, $bg);
        imagestring($img, 5, 20, 20, substr($text, 0, 40), $white);
        imagejpeg($img, $path, 85);
        imagedestroy($img);
    }
}