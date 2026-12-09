<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Support\Facades\File;

class CyleronVisualGenerator
{
    public static function ensurePlaceholder(): void
    {
        $dir = public_path('images/products');
        File::ensureDirectoryExists($dir);

        $svg = self::renderProofPlate(
            'Cyleron Studio Apparel',
            'Kaos',
            '#1D2430',
            'Tampak Depan',
            '240 GSM Combed',
            'front'
        );
        File::put($dir.'/placeholder.svg', $svg);
    }

    public static function generateBanners(): void
    {
        $dir = public_path('images/banners');
        File::ensureDirectoryExists($dir);

        // Keep banner files minimal geometric proof graphics without cartoon garments
        $heroSvg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 620" fill="none">
  <rect width="1200" height="620" fill="#17202B"/>
  <path d="M72 96 H1128 M72 524 H1128" stroke="#E7ECEE" stroke-opacity="0.22" stroke-width="1"/>
  <path d="M72 410 H1128" stroke="#E27B2E" stroke-width="1"/>
  <text x="72" y="210" font-family="Georgia, serif" font-size="68" fill="#F2F6F7">WEAR YOUR MOVE</text>
  <text x="72" y="268" font-family="system-ui, sans-serif" font-size="22" fill="#C8D2D6">Kaos 240 GSM, hoodie 330 GSM, kemeja kerja, dan celana cargo harian.</text>
  <text x="72" y="468" font-family="system-ui, sans-serif" font-size="16" fill="#E7ECEE">CYLERON STUDIO — JAKARTA SELATAN</text>
</svg>
SVG;

        $promoSvg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 400" fill="none">
  <rect width="1200" height="400" fill="#ECF0F2"/>
  <path d="M56 56 H1144 V344 H56 Z" stroke="#17202B" stroke-width="1"/>
  <path d="M56 120 H1144" stroke="#E27B2E" stroke-width="1"/>
  <text x="80" y="96" font-family="system-ui, sans-serif" font-size="16" fill="#46535E">Penawaran berlaku saat checkout</text>
  <text x="80" y="215" font-family="Georgia, serif" font-size="52" fill="#17202B">Beli 2 Gratis 1 dan Promo CYLERON15</text>
  <text x="80" y="275" font-family="system-ui, sans-serif" font-size="20" fill="#46535E">Gunakan kode BELI2GRATIS1, CYLERON15, HEMAT30K, atau ONGKIRFREE.</text>
</svg>
SVG;

        File::put($dir.'/hero-streetwear.svg', $heroSvg);
        File::put($dir.'/promo-drop.svg', $promoSvg);
    }

    /**
     * Generates architectural Studio textile proof plates (swatch grid + real material specs).
     *
     * @return list<array{path: string, label: string}>
     */
    public static function generateProductImages(
        string $slug,
        string $title,
        string $category,
        string $primaryColor,
        string $material
    ): array {
        $dir = public_path('images/products');
        File::ensureDirectoryExists($dir);

        $views = [
            ['suffix' => 'front', 'label' => 'Tampak Depan'],
            ['suffix' => 'back', 'label' => 'Tampak Belakang'],
            ['suffix' => 'detail', 'label' => 'Detail Bahan'],
        ];

        $result = [];
        foreach ($views as $view) {
            $filename = "{$slug}-{$view['suffix']}.svg";
            $svg = self::renderProofPlate($title, $category, $primaryColor, $view['label'], $material, $view['suffix']);
            File::put($dir.'/'.$filename, $svg);
            $result[] = [
                'path' => 'images/products/'.$filename,
                'label' => $view['label'],
            ];
        }

        return $result;
    }

    private static function renderProofPlate(
        string $title,
        string $category,
        string $swatchColor,
        string $viewLabel,
        string $material,
        string $viewType = 'front'
    ): string {
        $safeTitle = htmlspecialchars(mb_substr($title, 0, 32), ENT_XML1);
        $safeCategory = htmlspecialchars($category, ENT_XML1);
        $safeMaterial = htmlspecialchars(mb_substr($material, 0, 38), ENT_XML1);
        $safeView = htmlspecialchars($viewLabel, ENT_XML1);
        $safeHex = htmlspecialchars(strtoupper($swatchColor), ENT_XML1);

        $paper = $viewType === 'detail' ? '#17202B' : '#EDF1F3';
        $ink = $viewType === 'detail' ? '#F2F6F7' : '#17202B';
        $muted = $viewType === 'detail' ? '#9AA8B2' : '#53626E';
        $rule = $viewType === 'detail' ? '#303D4A' : '#CBD4D8';
        $accent = '#E27B2E';

        $plateIndex = match ($viewType) {
            'back' => '02',
            'detail' => '03',
            default => '01',
        };

        $weaveDensity = $viewType === 'detail' ? 14 : 24;
        $weaveLines = '';
        for ($i = 156; $i <= 540; $i += $weaveDensity) {
            $weaveLines .= "<line x1=\"76\" y1=\"{$i}\" x2=\"568\" y2=\"{$i}\" stroke=\"{$ink}\" stroke-opacity=\"0.08\" stroke-width=\"1\"/>";
        }
        for ($j = 96; $j <= 550; $j += $weaveDensity) {
            $weaveLines .= "<line x1=\"{$j}\" y1=\"140\" x2=\"{$j}\" y2=\"560\" stroke=\"{$ink}\" stroke-opacity=\"0.08\" stroke-width=\"1\"/>";
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 644 760" fill="none">
  <rect width="644" height="760" fill="{$paper}"/>
  <!-- Crop marks -->
  <path d="M24 36 H36 V24 M620 36 H608 V24 M24 724 H36 V736 M620 724 H608 V736" stroke="{$ink}" stroke-opacity="0.65" stroke-width="1"/>
  <!-- Outer proof frame -->
  <rect x="44" y="44" width="556" height="672" stroke="{$rule}" stroke-width="1"/>
  <!-- Top specification line -->
  <text x="68" y="84" font-family="system-ui, sans-serif" font-size="14" font-weight="500" fill="{$muted}">{$safeCategory} · Lembar {$plateIndex}</text>
  <text x="576" y="84" text-anchor="end" font-family="system-ui, sans-serif" font-size="14" font-weight="500" fill="{$muted}">{$safeView}</text>
  <line x1="68" y1="104" x2="576" y2="104" stroke="{$ink}" stroke-width="1"/>
  <!-- Construction orange metric guide -->
  <line x1="68" y1="140" x2="576" y2="140" stroke="{$accent}" stroke-width="1"/>
  <!-- Textile swatch field -->
  <rect x="68" y="140" width="508" height="420" fill="{$swatchColor}"/>
  {$weaveLines}
  <rect x="68" y="140" width="508" height="420" stroke="{$ink}" stroke-opacity="0.25" stroke-width="1"/>
  <rect x="88" y="502" width="124" height="36" fill="{$paper}"/>
  <text x="102" y="525" font-family="system-ui, sans-serif" font-size="13" font-weight="500" fill="{$ink}">Warna {$safeHex}</text>
  <!-- Bottom typography specimen -->
  <line x1="68" y1="590" x2="576" y2="590" stroke="{$rule}" stroke-width="1"/>
  <text x="68" y="636" font-family="Georgia, serif" font-size="26" fill="{$ink}">{$safeTitle}</text>
  <text x="68" y="672" font-family="system-ui, sans-serif" font-size="15" fill="{$muted}">{$safeMaterial}</text>
</svg>
SVG;
    }
}
