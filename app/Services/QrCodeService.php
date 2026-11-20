<?php

namespace App\Services;

/**
 * Pure PHP QR Code SVG Generator (Model 2, Byte Mode, Error Correction L).
 * Beroperasi mandiri secara offline tanpa paket eksternal atau dependensi eksternal.
 */
class QrCodeService
{
    // Galois Field GF(256) tables
    private static array $exp = [];
    private static array $log = [];
    private static bool $gfInit = false;

    // Kapasitas byte mode EC Level L untuk Version 1 sampai 10
    private static array $versionCapacities = [
        1 => 17,
        2 => 32,
        3 => 53,
        4 => 78,
        5 => 106,
        6 => 134,
        7 => 154,
        8 => 192,
        9 => 230,
        10 => 271,
    ];

    // Total data codewords dan EC codewords per version (EC Level L)
    private static array $ecParams = [
        // [total_codewords, ec_codewords, num_blocks]
        1 => [26, 7, 1],
        2 => [44, 10, 1],
        3 => [70, 15, 1],
        4 => [100, 20, 1],
        5 => [134, 26, 1],
        6 => [172, 36, 2],
        7 => [196, 40, 2],
        8 => [242, 48, 2],
        9 => [292, 60, 2],
        10 => [346, 72, 2],
    ];

    // Alignment pattern positions
    private static array $alignPositions = [
        1 => [],
        2 => [6, 18],
        3 => [6, 22],
        4 => [6, 26],
        5 => [6, 30],
        6 => [6, 34],
        7 => [6, 22, 38],
        8 => [6, 24, 42],
        9 => [6, 26, 46],
        10 => [6, 28, 50],
    ];

    private static function initGF(): void
    {
        if (self::$gfInit) {
            return;
        }

        self::$exp = array_fill(0, 512, 0);
        self::$log = array_fill(0, 256, 0);

        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            self::$exp[$i] = $x;
            self::$log[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D; // Primitive polynomial x^8 + x^4 + x^3 + x^2 + 1
            }
        }
        for ($i = 255; $i < 512; $i++) {
            self::$exp[$i] = self::$exp[$i - 255];
        }

        self::$gfInit = true;
    }

    private static function gfMul(int $x, int $y): int
    {
        if ($x === 0 || $y === 0) {
            return 0;
        }
        return self::$exp[self::$log[$x] + self::$log[$y]];
    }

    private static function rsPoly(int $n): array
    {
        $poly = [1];
        for ($i = 0; $i < $n; $i++) {
            $factor = [1, self::$exp[$i]];
            $newPoly = array_fill(0, count($poly) + 1, 0);
            for ($j = 0; $j < count($poly); $j++) {
                $newPoly[$j] ^= self::gfMul($poly[$j], $factor[0]);
                $newPoly[$j + 1] ^= self::gfMul($poly[$j], $factor[1]);
            }
            $poly = $newPoly;
        }
        return $poly;
    }

    private static function rsEncode(array $data, int $ecCount): array
    {
        self::initGF();
        $poly = self::rsPoly($ecCount);
        $remainder = array_fill(0, $ecCount, 0);

        foreach ($data as $byte) {
            $lead = $byte ^ $remainder[0];
            array_shift($remainder);
            $remainder[] = 0;

            if ($lead !== 0) {
                for ($i = 0; $i < $ecCount; $i++) {
                    $remainder[$i] ^= self::gfMul($poly[$i + 1], $lead);
                }
            }
        }

        return $remainder;
    }

    /**
     * Buat SVG QR code lengkap dari teks string.
     */
    public static function generateSvg(string $text, int $size = 240, string $darkColor = '#0F0D0C', string $lightColor = '#FFFFFF'): string
    {
        self::initGF();
        $textLen = strlen($text);

        // Pilih version terkecil yang muat
        $version = 1;
        foreach (self::$versionCapacities as $v => $cap) {
            if ($textLen <= $cap) {
                $version = $v;
                break;
            }
        }
        if ($textLen > self::$versionCapacities[10]) {
            $version = 10;
        }

        [$totalCodewords, $ecCodewords, $blocks] = self::$ecParams[$version];
        $dataCodewords = $totalCodewords - $ecCodewords;

        // 1. Bit Stream Encoding (Byte Mode: 0100)
        $bits = '0100';
        $charCountBits = ($version < 10) ? 8 : 16;
        $bits .= str_pad(decbin($textLen), $charCountBits, '0', STR_PAD_LEFT);

        for ($i = 0; $i < $textLen; $i++) {
            $bits .= str_pad(decbin(ord($text[$i])), 8, '0', STR_PAD_LEFT);
        }

        // Terminator (hingga 4 nol)
        $capacityBits = $dataCodewords * 8;
        $terminatorLen = min(4, $capacityBits - strlen($bits));
        if ($terminatorLen > 0) {
            $bits .= str_repeat('0', $terminatorLen);
        }

        // Padding to byte boundary
        if (strlen($bits) % 8 !== 0) {
            $bits .= str_repeat('0', 8 - (strlen($bits) % 8));
        }

        // Pad bytes (0xEC dan 0x11 selang-seling)
        $padBytes = ['11101100', '00010001'];
        $padIndex = 0;
        while (strlen($bits) < $capacityBits) {
            $bits .= $padBytes[$padIndex % 2];
            $padIndex++;
        }

        // Ubah bits menjadi data codewords array
        $codewords = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $codewords[] = bindec(substr($bits, $i, 8));
        }

        // Reed Solomon Error Correction per blok
        $codewordsPerBlock = (int) ($dataCodewords / $blocks);
        $ecPerBlock = (int) ($ecCodewords / $blocks);
        $finalCodewords = [];

        $dataBlocks = [];
        $ecBlocks = [];

        for ($b = 0; $b < $blocks; $b++) {
            $start = $b * $codewordsPerBlock;
            $len = ($b === $blocks - 1) ? ($dataCodewords - $start) : $codewordsPerBlock;
            $blockData = array_slice($codewords, $start, $len);
            $blockEc = self::rsEncode($blockData, $ecPerBlock);

            $dataBlocks[] = $blockData;
            $ecBlocks[] = $blockEc;
        }

        // Interleave data blocks
        $maxDataLen = max(array_map('count', $dataBlocks));
        for ($i = 0; $i < $maxDataLen; $i++) {
            for ($b = 0; $b < $blocks; $b++) {
                if (isset($dataBlocks[$b][$i])) {
                    $finalCodewords[] = $dataBlocks[$b][$i];
                }
            }
        }

        // Interleave EC blocks
        for ($i = 0; $i < $ecPerBlock; $i++) {
            for ($b = 0; $b < $blocks; $b++) {
                $finalCodewords[] = $ecBlocks[$b][$i];
            }
        }

        // Total modules per sisi
        $modules = 17 + 4 * $version;
        $matrix = array_fill(0, $modules, array_fill(0, $modules, null));
        $reserved = array_fill(0, $modules, array_fill(0, $modules, false));

        // 2. Pasang Function Patterns (Finder, Separator, Timing, Alignment)
        // Helper pasang pola finder 7x7
        $setFinder = function ($r0, $c0) use (&$matrix, &$reserved) {
            for ($r = 0; $r < 7; $r++) {
                for ($c = 0; $c < 7; $c++) {
                    $isDark = ($r === 0 || $r === 6 || $c === 0 || $c === 6 || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4));
                    $matrix[$r0 + $r][$c0 + $c] = $isDark ? 1 : 0;
                    $reserved[$r0 + $r][$c0 + $c] = true;
                }
            }
        };

        $setFinder(0, 0);
        $setFinder(0, $modules - 7);
        $setFinder($modules - 7, 0);

        // Separators sekeliling finder
        for ($i = 0; $i < 8; $i++) {
            // Top-left
            if (isset($matrix[7][$i])) { $matrix[7][$i] = 0; $reserved[7][$i] = true; }
            if (isset($matrix[$i][7])) { $matrix[$i][7] = 0; $reserved[$i][7] = true; }
            // Top-right
            $trCol = $modules - 8 + $i;
            if ($trCol < $modules) {
                $matrix[7][$trCol] = 0; $reserved[7][$trCol] = true;
                $matrix[$i][$modules - 8] = 0; $reserved[$i][$modules - 8] = true;
            }
            // Bottom-left
            $blRow = $modules - 8 + $i;
            if ($blRow < $modules) {
                $matrix[$blRow][7] = 0; $reserved[$blRow][7] = true;
                $matrix[$modules - 8][$i] = 0; $reserved[$modules - 8][$i] = true;
            }
        }

        // Timing patterns (row 6 dan col 6)
        for ($i = 8; $i < $modules - 8; $i++) {
            $val = ($i % 2 === 0) ? 1 : 0;
            if (!$reserved[6][$i]) { $matrix[6][$i] = $val; $reserved[6][$i] = true; }
            if (!$reserved[$i][6]) { $matrix[$i][6] = $val; $reserved[$i][6] = true; }
        }

        // Alignment patterns
        $aligns = self::$alignPositions[$version];
        foreach ($aligns as $ar) {
            foreach ($aligns as $ac) {
                // Lewatkan jika bertumpuk dengan finder patterns
                if (($ar < 9 && $ac < 9) || ($ar < 9 && $ac > $modules - 9) || ($ar > $modules - 9 && $ac < 9)) {
                    continue;
                }
                for ($r = -2; $r <= 2; $r++) {
                    for ($c = -2; $c <= 2; $c++) {
                        $isDark = (abs($r) === 2 || abs($c) === 2 || ($r === 0 && $c === 0));
                        $matrix[$ar + $r][$ac + $c] = $isDark ? 1 : 0;
                        $reserved[$ar + $r][$ac + $c] = true;
                    }
                }
            }
        }

        // Dark module
        $matrix[4 * $version + 9][8] = 1;
        $reserved[4 * $version + 9][8] = true;

        // Cadangkan format info area (15 bits)
        for ($i = 0; $i <= 8; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }
        for ($i = 0; $i < 8; $i++) {
            $reserved[8][$modules - 1 - $i] = true;
            $reserved[$modules - 1 - $i][8] = true;
        }

        // 3. Masukkan Data Bits dengan Zigzag
        $allBits = '';
        foreach ($finalCodewords as $cw) {
            $allBits .= str_pad(decbin($cw), 8, '0', STR_PAD_LEFT);
        }

        $bitIdx = 0;
        $bitLen = strlen($allBits);
        $col = $modules - 1;
        $up = true;

        while ($col > 0) {
            if ($col === 6) {
                $col--; // Lewatkan timing pattern column
            }

            for ($rowStep = 0; $rowStep < $modules; $rowStep++) {
                $r = $up ? ($modules - 1 - $rowStep) : $rowStep;
                for ($c = $col; $c >= $col - 1; $c--) {
                    if (!$reserved[$r][$c]) {
                        $bit = ($bitIdx < $bitLen) ? (int)$allBits[$bitIdx++] : 0;
                        // Terapkan mask 0: (r + c) % 2 === 0
                        if (($r + $c) % 2 === 0) {
                            $bit ^= 1;
                        }
                        $matrix[$r][$c] = $bit;
                    }
                }
            }
            $col -= 2;
            $up = !$up;
        }

        // 4. Tulis Format Info (EC Level L = 01, Mask 0 = 000 -> 01000)
        // Format info string untuk L, Mask 0 dengan BCH error correction dan mask XOR 101010000010010 = 111011111000100
        $formatBits = '111011111000100';

        // Tulis format bits ke sekitar finder
        $fbPos1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8]
        ];
        $fbPos2 = [
            [$modules - 1, 8], [$modules - 2, 8], [$modules - 3, 8], [$modules - 4, 8],
            [$modules - 5, 8], [$modules - 6, 8], [$modules - 7, 8], [$modules - 8, 8],
            [8, $modules - 8], [8, $modules - 7], [8, $modules - 6], [8, $modules - 5],
            [8, $modules - 4], [8, $modules - 3], [8, $modules - 2], [8, $modules - 1]
        ];

        for ($i = 0; $i < 15; $i++) {
            $bit = (int)$formatBits[$i];
            $matrix[$fbPos1[$i][0]][$fbPos1[$i][1]] = $bit;
        }
        for ($i = 0; $i < 7; $i++) {
            $matrix[$modules - 1 - $i][8] = (int)$formatBits[$i];
        }
        for ($i = 0; $i < 8; $i++) {
            $matrix[8][$modules - 8 + $i] = (int)$formatBits[7 + $i];
        }

        // 5. Render ke Format SVG
        $quietZone = 4;
        $totalSize = $modules + ($quietZone * 2);
        $rects = [];

        for ($r = 0; $r < $modules; $r++) {
            for ($c = 0; $c < $modules; $c++) {
                if ($matrix[$r][$c] === 1) {
                    $x = $c + $quietZone;
                    $y = $r + $quietZone;
                    $rects[] = "<rect x=\"{$x}\" y=\"{$y}\" width=\"1\" height=\"1\" fill=\"{$darkColor}\" />";
                }
            }
        }

        $rectsJoined = implode('', $rects);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$totalSize} {$totalSize}" width="100%" height="100%" class="w-full h-full block" shape-rendering="crispEdges">
    <rect width="100%" height="100%" fill="{$lightColor}" />
    {$rectsJoined}
</svg>
SVG;
    }
}
