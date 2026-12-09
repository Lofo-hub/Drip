<?php

class Chart
{
    public static function line(array $points, string $title, string $unit = 'Ar'): string
    {
        $w = 640; $h = 260;
        $ml = 64; $mr = 16; $mt = 16; $mb = 36;
        $iw = $w - $ml - $mr;
        $ih = $h - $mt - $mb;

        $n = count($points);
        $max = 0.0;
        foreach ($points as $p) {
            $max = max($max, (float)$p['value']);
        }
        $max = self::niceMax($max);

        $x = function (int $i) use ($n, $ml, $iw): float {
            return round($n > 1 ? $ml + $iw * $i / ($n - 1) : $ml + $iw / 2, 1);
        };
        $y = function (float $v) use ($mt, $ih, $max): float {
            return round($mt + $ih - ($max > 0 ? $ih * $v / $max : 0), 1);
        };

        $svg  = '<svg class="chart" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-labelledby="chart-title">';
        $svg .= '<title id="chart-title">' . e($title) . '</title>';

        foreach ([0, 0.5, 1] as $f) {
            $v = $max * $f;
            $yy = $y($v);
            $svg .= '<line class="chart-grid" x1="' . $ml . '" x2="' . ($w - $mr) . '" y1="' . $yy . '" y2="' . $yy . '"/>';
            $svg .= '<text class="chart-axis" x="' . ($ml - 8) . '" y="' . ($yy + 4) . '" text-anchor="end">' . e(self::short($v)) . '</text>';
        }

        $step = max(1, (int)ceil($n / 8));
        for ($i = 0; $i < $n; $i += $step) {
            $svg .= '<text class="chart-axis" x="' . $x($i) . '" y="' . ($h - 12) . '" text-anchor="middle">' . e($points[$i]['label']) . '</text>';
        }

        if ($n > 1) {
            $coords = [];
            foreach ($points as $i => $p) {
                $coords[] = $x($i) . ',' . $y((float)$p['value']);
            }
            $svg .= '<polyline class="chart-line" points="' . implode(' ', $coords) . '"/>';
        }
        foreach ($points as $i => $p) {
            $tip = $p['label'] . ' : ' . number_format((float)$p['value'], 0, ',', ' ') . ' ' . $unit;
            $svg .= '<circle class="chart-dot" cx="' . $x($i) . '" cy="' . $y((float)$p['value']) . '" r="3.5"><title>' . e($tip) . '</title></circle>';
        }

        return $svg . '</svg>';
    }

    private static function niceMax(float $max): float
    {
        if ($max <= 0) return 1;
        $pow = pow(10, floor(log10($max)));
        foreach ([1, 2, 2.5, 5, 10] as $m) {
            if ($max <= $m * $pow) return $m * $pow;
        }
        return 10 * $pow;
    }

    private static function short(float $v): string
    {
        if ($v >= 1000000) return rtrim(rtrim(number_format($v / 1000000, 1, ',', ''), '0'), ',') . ' M';
        if ($v >= 1000)    return number_format($v / 1000, 0, ',', ' ') . ' k';
        return (string)round($v);
    }
}