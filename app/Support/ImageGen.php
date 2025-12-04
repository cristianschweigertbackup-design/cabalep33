<?php

namespace App\Support;

class ImageGen
{
    public static function ensureDir(string $dir): void
    {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    public static function newsThumb(string $title, string $slug): string
    {
        $brand = config('brand.color', '#3ba0ff');
        $accent = config('brand.accent', '#6ee7b7');

        $safeTitle = htmlspecialchars(mb_substr($title, 0, 80));
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 630" preserveAspectRatio="xMidYMid slice">
  <defs>
    <linearGradient id="g" x1="0" x2="1">
      <stop offset="0" stop-color="{$brand}"/>
      <stop offset="1" stop-color="{$accent}"/>
    </linearGradient>
    <linearGradient id="bg" x1="0.2" y1="0" x2="0.8" y2="1">
      <stop offset="0%" stop-color="#0b0f1e"/>
      <stop offset="100%" stop-color="#0f1324"/>
    </linearGradient>
  </defs>
  <rect width="1200" height="630" fill="url(#bg)"/>
  <g opacity="0.25" stroke="url(#g)" stroke-width="2" fill="none">
    <path d="M0,560 C200,520 400,620 600,560 800,500 1000,540 1200,520"/>
    <path d="M0,520 C200,460 400,600 600,520 800,440 1000,520 1200,480"/>
  </g>
  <rect x="48" y="420" width="240" height="46" rx="12" fill="#161a30" stroke="#262b4a"/>
  <rect x="48" y="420" width="120" height="46" rx="12" fill="url(#g)"/>
  <text x="108" y="450" text-anchor="middle" font-family="Segoe UI, Roboto, Arial" font-size="20" font-weight="700" fill="#0a0c16">NEWS</text>
  <text x="48" y="360" font-family="Segoe UI, Roboto, Arial" font-size="56" font-weight="800" fill="#e8e9f0">{$safeTitle}</text>
  <text x="48" y="392" font-family="Segoe UI, Roboto, Arial" font-size="18" fill="#a2a5b8">cabalonline</text>
  <circle cx="1120" cy="72" r="40" fill="url(#g)" opacity="0.2"/>
  <circle cx="60" cy="80" r="24" fill="url(#g)" opacity="0.3"/>
  <circle cx="1140" cy="590" r="18" fill="url(#g)" opacity="0.4"/>
  <rect x="0" y="0" width="1200" height="630" fill="none" stroke="#1f2440"/>
  <style>text{paint-order:stroke; stroke:#0008; stroke-width:2px}</style>
</svg>
SVG;

        $dir = public_path('uploads/news');
        self::ensureDir($dir);
        $path = $dir . DIRECTORY_SEPARATOR . $slug . '-auto.svg';
        file_put_contents($path, $svg);
        return 'uploads/news/' . $slug . '-auto.svg';
    }
}

