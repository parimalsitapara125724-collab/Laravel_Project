<?php

namespace App\Support;

/**
 * Small, dependency-free QR code encoder (byte mode, error correction level M, versions 1-10 = up to 214 bytes).
 * Based on the public algorithm of the QR Code specification (ISO/IEC 18004), so the certificate QR code
 * works without installing any package, in the browser page and inside the PDF.
 *
 *   QrCode::matrix('https://example.com/verify/ABC')  ->  list of rows, each a list of booleans (true = dark module), or null if too long
 *   QrCode::svg($text)                                ->  SVG markup (string) or null
 */
class QrCode
{
    private const MAX_VERSION = 10;
    // Level M: error-correction codewords per block and number of blocks, index = version.
    private const ECC_PER_BLOCK = [-1, 10, 16, 26, 18, 24, 16, 18, 22, 22, 26];
    private const NUM_BLOCKS = [-1, 1, 1, 1, 2, 2, 4, 4, 4, 5, 5];
    private const FORMAT_BITS_M = 0;

    private int $size;
    /** @var array<int, array<int, bool>> */
    private array $modules = [];
    /** @var array<int, array<int, bool>> */
    private array $isFunction = [];

    private function __construct(private int $version, array $dataCodewords)
    {
        $this->size = $version * 4 + 17;
        for ($y = 0; $y < $this->size; $y++) {
            $this->modules[$y] = array_fill(0, $this->size, false);
            $this->isFunction[$y] = array_fill(0, $this->size, false);
        }

        $this->drawFunctionPatterns();
        $this->drawCodewords($this->addEccAndInterleave($dataCodewords));

        // Try all 8 masks and keep the one with the lowest penalty.
        $best = 0;
        $bestPenalty = PHP_INT_MAX;
        for ($mask = 0; $mask < 8; $mask++) {
            $this->applyMask($mask);
            $this->drawFormatBits($mask);
            $penalty = $this->penalty();
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $best = $mask;
            }
            $this->applyMask($mask); // XOR again = undo
        }
        $this->applyMask($best);
        $this->drawFormatBits($best);
    }

    /** @return array<int, array<int, bool>>|null */
    public static function matrix(string $text): ?array
    {
        $bytes = array_values(unpack('C*', $text) ?: []);
        $length = count($bytes);

        for ($version = 1; $version <= self::MAX_VERSION; $version++) {
            $capacityBits = self::dataCodewords($version) * 8;
            $countBits = $version <= 9 ? 8 : 16;
            $needed = 4 + $countBits + $length * 8;
            if ($needed > $capacityBits) {
                continue;
            }

            $bits = [];
            self::appendBits($bits, 0b0100, 4);          // byte mode
            self::appendBits($bits, $length, $countBits);
            foreach ($bytes as $byte) {
                self::appendBits($bits, $byte, 8);
            }
            self::appendBits($bits, 0, min(4, $capacityBits - count($bits))); // terminator
            self::appendBits($bits, 0, (8 - count($bits) % 8) % 8);            // pad to a whole byte

            $codewords = [];
            for ($i = 0; $i < count($bits); $i += 8) {
                $value = 0;
                for ($j = 0; $j < 8; $j++) {
                    $value = ($value << 1) | $bits[$i + $j];
                }
                $codewords[] = $value;
            }
            for ($pad = 0xEC; count($codewords) < self::dataCodewords($version); $pad ^= 0xEC ^ 0x11) {
                $codewords[] = $pad;
            }

            return (new self($version, $codewords))->modules;
        }

        return null;
    }

    public static function svg(string $text, int $border = 2, string $dark = '#000000', string $light = '#ffffff'): ?string
    {
        $matrix = self::matrix($text);
        if ($matrix === null) {
            return null;
        }

        $size = count($matrix);
        $total = $size + $border * 2;
        $path = '';
        foreach ($matrix as $y => $row) {
            foreach ($row as $x => $isDark) {
                if ($isDark) {
                    $path .= 'M' . ($x + $border) . ',' . ($y + $border) . 'h1v1h-1z';
                }
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $total . ' ' . $total . '" shape-rendering="crispEdges">'
            . '<rect width="100%" height="100%" fill="' . $light . '"/><path d="' . $path . '" fill="' . $dark . '"/></svg>';
    }

    /* ---------- capacity helpers ---------- */

    private static function rawModules(int $version): int
    {
        $result = (16 * $version + 128) * $version + 64;
        if ($version >= 2) {
            $align = intdiv($version, 7) + 2;
            $result -= (25 * $align - 10) * $align - 55;
            if ($version >= 7) {
                $result -= 36;
            }
        }

        return $result;
    }

    private static function dataCodewords(int $version): int
    {
        return intdiv(self::rawModules($version), 8) - self::ECC_PER_BLOCK[$version] * self::NUM_BLOCKS[$version];
    }

    private static function appendBits(array &$bits, int $value, int $count): void
    {
        for ($i = $count - 1; $i >= 0; $i--) {
            $bits[] = ($value >> $i) & 1;
        }
    }

    /* ---------- function patterns ---------- */

    private function setFunction(int $x, int $y, bool $dark): void
    {
        $this->modules[$y][$x] = $dark;
        $this->isFunction[$y][$x] = true;
    }

    private function drawFunctionPatterns(): void
    {
        for ($i = 0; $i < $this->size; $i++) {
            $this->setFunction(6, $i, $i % 2 === 0);
            $this->setFunction($i, 6, $i % 2 === 0);
        }

        $this->drawFinder(3, 3);
        $this->drawFinder($this->size - 4, 3);
        $this->drawFinder(3, $this->size - 4);

        $positions = $this->alignmentPositions();
        $n = count($positions);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if (($i === 0 && $j === 0) || ($i === 0 && $j === $n - 1) || ($i === $n - 1 && $j === 0)) {
                    continue;
                }
                $this->drawAlignment($positions[$i], $positions[$j]);
            }
        }

        $this->drawFormatBits(0); // reserves the area; the real mask is written later
        $this->drawVersion();
    }

    private function alignmentPositions(): array
    {
        if ($this->version === 1) {
            return [];
        }
        $count = intdiv($this->version, 7) + 2;
        $step = $this->version === 32 ? 26 : intdiv($this->version * 8 + $count * 3 + 5, $count * 4 - 4) * 2;
        $result = [6];
        for ($pos = $this->size - 7; count($result) < $count; $pos -= $step) {
            array_splice($result, 1, 0, [$pos]);
        }

        return $result;
    }

    private function drawFinder(int $x, int $y): void
    {
        for ($dy = -4; $dy <= 4; $dy++) {
            for ($dx = -4; $dx <= 4; $dx++) {
                $dist = max(abs($dx), abs($dy));
                $xx = $x + $dx;
                $yy = $y + $dy;
                if ($xx >= 0 && $xx < $this->size && $yy >= 0 && $yy < $this->size) {
                    $this->setFunction($xx, $yy, $dist !== 2 && $dist !== 4);
                }
            }
        }
    }

    private function drawAlignment(int $x, int $y): void
    {
        for ($dy = -2; $dy <= 2; $dy++) {
            for ($dx = -2; $dx <= 2; $dx++) {
                $this->setFunction($x + $dx, $y + $dy, max(abs($dx), abs($dy)) !== 1);
            }
        }
    }

    private function drawFormatBits(int $mask): void
    {
        $data = (self::FORMAT_BITS_M << 3) | $mask;
        $rem = $data;
        for ($i = 0; $i < 10; $i++) {
            $rem = ($rem << 1) ^ (($rem >> 9) * 0x537);
        }
        $bits = (($data << 10) | $rem) ^ 0x5412;

        for ($i = 0; $i <= 5; $i++) {
            $this->setFunction(8, $i, (($bits >> $i) & 1) !== 0);
        }
        $this->setFunction(8, 7, (($bits >> 6) & 1) !== 0);
        $this->setFunction(8, 8, (($bits >> 7) & 1) !== 0);
        $this->setFunction(7, 8, (($bits >> 8) & 1) !== 0);
        for ($i = 9; $i < 15; $i++) {
            $this->setFunction(14 - $i, 8, (($bits >> $i) & 1) !== 0);
        }

        for ($i = 0; $i < 8; $i++) {
            $this->setFunction($this->size - 1 - $i, 8, (($bits >> $i) & 1) !== 0);
        }
        for ($i = 8; $i < 15; $i++) {
            $this->setFunction(8, $this->size - 15 + $i, (($bits >> $i) & 1) !== 0);
        }
        $this->setFunction(8, $this->size - 8, true); // the always-dark module
    }

    private function drawVersion(): void
    {
        if ($this->version < 7) {
            return;
        }
        $rem = $this->version;
        for ($i = 0; $i < 12; $i++) {
            $rem = ($rem << 1) ^ (($rem >> 11) * 0x1F25);
        }
        $bits = ($this->version << 12) | $rem;

        for ($i = 0; $i < 18; $i++) {
            $dark = (($bits >> $i) & 1) !== 0;
            $a = $this->size - 11 + $i % 3;
            $b = intdiv($i, 3);
            $this->setFunction($a, $b, $dark);
            $this->setFunction($b, $a, $dark);
        }
    }

    /* ---------- error correction ---------- */

    private function addEccAndInterleave(array $data): array
    {
        $numBlocks = self::NUM_BLOCKS[$this->version];
        $eccLen = self::ECC_PER_BLOCK[$this->version];
        $raw = intdiv(self::rawModules($this->version), 8);
        $numShort = $numBlocks - $raw % $numBlocks;
        $shortLen = intdiv($raw, $numBlocks);

        $divisor = $this->rsDivisor($eccLen);
        $blocks = [];
        $k = 0;
        for ($i = 0; $i < $numBlocks; $i++) {
            $length = $shortLen - $eccLen + ($i < $numShort ? 0 : 1);
            $chunk = array_slice($data, $k, $length);
            $k += $length;
            $ecc = $this->rsRemainder($chunk, $divisor);
            if ($i < $numShort) {
                $chunk[] = 0; // placeholder so every block has the same length when interleaving
            }
            $blocks[] = array_merge($chunk, $ecc);
        }

        $result = [];
        for ($i = 0; $i < count($blocks[0]); $i++) {
            foreach ($blocks as $j => $block) {
                if ($i !== $shortLen - $eccLen || $j >= $numShort) {
                    $result[] = $block[$i];
                }
            }
        }

        return $result;
    }

    private function rsMultiply(int $x, int $y): int
    {
        $z = 0;
        for ($i = 7; $i >= 0; $i--) {
            $z = ($z << 1) ^ (($z >> 7) * 0x11D);
            $z ^= (($y >> $i) & 1) * $x;
        }

        return $z;
    }

    private function rsDivisor(int $degree): array
    {
        $result = array_fill(0, $degree, 0);
        $result[$degree - 1] = 1;
        $root = 1;
        for ($i = 0; $i < $degree; $i++) {
            for ($j = 0; $j < $degree; $j++) {
                $result[$j] = $this->rsMultiply($result[$j], $root);
                if ($j + 1 < $degree) {
                    $result[$j] ^= $result[$j + 1];
                }
            }
            $root = $this->rsMultiply($root, 0x02);
        }

        return $result;
    }

    private function rsRemainder(array $data, array $divisor): array
    {
        $result = array_fill(0, count($divisor), 0);
        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($result);
            $result[] = 0;
            foreach ($divisor as $i => $coef) {
                $result[$i] ^= $this->rsMultiply($coef, $factor);
            }
        }

        return $result;
    }

    /* ---------- placing data and masking ---------- */

    private function drawCodewords(array $data): void
    {
        $i = 0;
        $total = count($data) * 8;
        for ($right = $this->size - 1; $right >= 1; $right -= 2) {
            if ($right === 6) {
                $right = 5;
            }
            for ($vert = 0; $vert < $this->size; $vert++) {
                for ($j = 0; $j < 2; $j++) {
                    $x = $right - $j;
                    $upward = (($right + 1) & 2) === 0;
                    $y = $upward ? $this->size - 1 - $vert : $vert;
                    if (! $this->isFunction[$y][$x] && $i < $total) {
                        $this->modules[$y][$x] = (($data[$i >> 3] >> (7 - ($i & 7))) & 1) !== 0;
                        $i++;
                    }
                }
            }
        }
    }

    private function applyMask(int $mask): void
    {
        for ($y = 0; $y < $this->size; $y++) {
            for ($x = 0; $x < $this->size; $x++) {
                $invert = match ($mask) {
                    0 => ($x + $y) % 2 === 0,
                    1 => $y % 2 === 0,
                    2 => $x % 3 === 0,
                    3 => ($x + $y) % 3 === 0,
                    4 => (intdiv($x, 3) + intdiv($y, 2)) % 2 === 0,
                    5 => $x * $y % 2 + $x * $y % 3 === 0,
                    6 => ($x * $y % 2 + $x * $y % 3) % 2 === 0,
                    default => (($x + $y) % 2 + $x * $y % 3) % 2 === 0,
                };
                if (! $this->isFunction[$y][$x] && $invert) {
                    $this->modules[$y][$x] = ! $this->modules[$y][$x];
                }
            }
        }
    }

    // Simplified penalty: long runs, 2x2 blocks and dark/light balance. Any mask gives a valid code; this only picks a friendlier one.
    private function penalty(): int
    {
        $score = 0;
        $n = $this->size;

        for ($a = 0; $a < $n; $a++) {
            foreach ([false, true] as $vertical) {
                $run = 1;
                for ($b = 1; $b < $n; $b++) {
                    $cur = $vertical ? $this->modules[$b][$a] : $this->modules[$a][$b];
                    $prev = $vertical ? $this->modules[$b - 1][$a] : $this->modules[$a][$b - 1];
                    if ($cur === $prev) {
                        $run++;
                        if ($run === 5) {
                            $score += 3;
                        } elseif ($run > 5) {
                            $score++;
                        }
                    } else {
                        $run = 1;
                    }
                }
            }
        }

        $dark = 0;
        for ($y = 0; $y < $n; $y++) {
            for ($x = 0; $x < $n; $x++) {
                $dark += $this->modules[$y][$x] ? 1 : 0;
                if ($x < $n - 1 && $y < $n - 1) {
                    $c = $this->modules[$y][$x];
                    if ($c === $this->modules[$y][$x + 1] && $c === $this->modules[$y + 1][$x] && $c === $this->modules[$y + 1][$x + 1]) {
                        $score += 3;
                    }
                }
            }
        }
        $percent = $dark * 100 / ($n * $n);
        $score += (int) (abs($percent - 50) / 5) * 10;

        return $score;
    }
}
