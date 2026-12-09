<?php

namespace App\Support;

/**
 * Tiny isometric projection helper for the hand-drawn SVG illustrations.
 *
 * World axes: x runs to the lower right, y to the lower left, z straight up.
 * One world unit is $unit pixels along each axis.
 */
class Iso
{
    public function __construct(
        public float $ox = 0,
        public float $oy = 0,
        public float $unit = 10,
    ) {}

    /** Screen coordinates for a world point. */
    public function xy(float $x, float $y, float $z = 0): array
    {
        return [
            round($this->ox + ($x - $y) * $this->unit * 0.8660254, 2),
            round($this->oy + ($x + $y) * $this->unit * 0.5 - $z * $this->unit, 2),
        ];
    }

    /** "x,y" string for a world point. */
    public function pt(float $x, float $y, float $z = 0): string
    {
        return implode(',', $this->xy($x, $y, $z));
    }

    /** SVG points attribute for a list of [x, y, z] world points. */
    public function poly(array $points): string
    {
        return implode(' ', array_map(fn ($p) => $this->pt($p[0], $p[1], $p[2] ?? 0), $points));
    }

    /**
     * The three visible faces of a box whose back corner sits at ($x, $y, $z).
     *
     * @return array{top: string, left: string, right: string}
     */
    public function box(float $x, float $y, float $z, float $w, float $d, float $h): array
    {
        $x2 = $x + $w;
        $y2 = $y + $d;
        $z2 = $z + $h;

        return [
            'top' => $this->poly([[$x, $y, $z2], [$x2, $y, $z2], [$x2, $y2, $z2], [$x, $y2, $z2]]),
            'left' => $this->poly([[$x, $y2, $z], [$x2, $y2, $z], [$x2, $y2, $z2], [$x, $y2, $z2]]),
            'right' => $this->poly([[$x2, $y, $z], [$x2, $y2, $z], [$x2, $y2, $z2], [$x2, $y, $z2]]),
        ];
    }

    /** A straight segment between two world points, as an SVG path. */
    public function line(array $a, array $b): string
    {
        return 'M'.$this->pt(...$a).'L'.$this->pt(...$b);
    }

    /** SVG group for a shaded box. Tone: white, navy, orange or plate. */
    public function solid(float $x, float $y, float $z, float $w, float $d, float $h, string $tone = 'white'): string
    {
        $f = $this->box($x, $y, $z, $w, $d, $h);

        return '<g class="t-'.$tone.'">'
            .'<polygon class="left" points="'.$f['left'].'"/>'
            .'<polygon class="right" points="'.$f['right'].'"/>'
            .'<polygon class="top" points="'.$f['top'].'"/>'
            .'</g>';
    }

    /** Soft floor shadow under a footprint. */
    public function shadow(float $x, float $y, float $w, float $d, float $grow = 0.8): string
    {
        return '<polygon class="shadow" points="'.$this->poly([
            [$x - $grow, $y - $grow * 0.2, 0], [$x + $w + $grow, $y - $grow * 0.2, 0],
            [$x + $w + $grow, $y + $d + $grow, 0], [$x - $grow, $y + $d + $grow, 0],
        ]).'"/>';
    }

    /**
     * One rack server unit: a box with an orange status LED and vent slots
     * drawn on its front-left face.
     */
    public function server(float $x, float $y, float $z, float $w, float $d, float $h, string $tone = 'white', bool $led = true): string
    {
        $face = $y + $d;
        $mid = $z + $h / 2;
        $svg = '<g class="t-'.$tone.'">'.$this->solid($x, $y, $z, $w, $d, $h, $tone);

        if ($led) {
            $svg .= '<path class="led" d="'.$this->line([$x + 0.7, $face, $mid], [$x + 0.7 + $w * 0.14, $face, $mid]).'"/>';
        }

        $start = $x + $w * 0.42;
        for ($i = 0; $i < 5; $i++) {
            $vx = $start + $i * ($w * 0.1);
            $svg .= '<path class="vent" d="'.$this->line([$vx, $face, $z + $h * 0.28], [$vx, $face, $z + $h * 0.72]).'"/>';
        }

        return $svg.'</g>';
    }

    /** Polygon on the front-left face (the y = $y plane) between u1..u2 along x and z1..z2. */
    private function frontQuad(float $y, float $u1, float $u2, float $z1, float $z2, string $class): string
    {
        return '<polygon class="'.$class.'" points="'.$this->poly([[$u1, $y, $z1], [$u2, $y, $z1], [$u2, $y, $z2], [$u1, $y, $z2]]).'"/>';
    }

    /**
     * A detailed rack chassis: shaded faces, a lid seam, a handle ear with a
     * status LED, a grid of drive bays on the front and vent slots on the side.
     * $led: 'on', 'idle' or null.
     */
    public function chassis(float $x, float $y, float $z, float $w, float $d, float $h, string $tone = 'white', ?string $led = 'on', bool $bays = true): string
    {
        $x2 = $x + $w;
        $y2 = $y + $d;
        $z2 = $z + $h;
        $f = $this->box($x, $y, $z, $w, $d, $h);

        $svg = '<g class="t-'.$tone.' unit">'
            .'<polygon class="left" points="'.$f['left'].'"/>'
            .'<polygon class="right" points="'.$f['right'].'"/>'
            .'<polygon class="top" points="'.$f['top'].'"/>';

        // lid seam, inset from the top edges
        $m = min(0.35, $w * 0.09, $d * 0.09);
        $svg .= '<polygon class="seam" points="'.$this->poly([[$x + $m, $y + $m, $z2], [$x2 - $m, $y + $m, $z2], [$x2 - $m, $y2 - $m, $z2], [$x + $m, $y2 - $m, $z2]]).'"/>';

        // a light catch just under the front top edge
        $svg .= '<path class="hl" d="'.$this->line([$x + 0.05, $y2, $z2 - 0.07], [$x2 - 0.05, $y2, $z2 - 0.07]).'"/>';

        $pad = min(0.2, $h * 0.15);
        $ear = min(1.1, $w * 0.24);

        if ($led) {
            [$lx, $ly] = $this->xy($x + $ear * 0.42, $y2, $z + $h / 2);
            $svg .= '<circle class="'.($led === 'on' ? 'led-on' : 'led-idle').'" cx="'.$lx.'" cy="'.$ly.'" r="'.round(max(1.7, $this->unit * 0.12), 2).'"/>';
        }
        $svg .= '<path class="ear" d="'.$this->line([$x + $ear, $y2, $z + $pad], [$x + $ear, $y2, $z2 - $pad]).'"/>';

        if ($bays) {
            $b1 = $x + $ear + 0.12;
            $b2 = $x2 - 0.22;
            $cols = max(1, (int) floor(($b2 - $b1) / 0.82));
            $rows = max(1, min(8, (int) floor(($h - 2 * $pad) / 0.44)));
            $cw = ($b2 - $b1) / $cols;
            $rh = ($h - 2 * $pad) / $rows;
            for ($r = 0; $r < $rows; $r++) {
                for ($c = 0; $c < $cols; $c++) {
                    $svg .= $this->frontQuad($y2, $b1 + $c * $cw + 0.06, $b1 + ($c + 1) * $cw - 0.06,
                        $z + $pad + $r * $rh + 0.06, $z + $pad + ($r + 1) * $rh - 0.06, 'bay-slot');
                }
            }
        }

        // vent slots down the side face
        $count = max(0, (int) floor(($d - 1.0) / 0.42));
        for ($i = 0; $i < $count; $i++) {
            $v = $y + 0.5 + $i * 0.42;
            $svg .= '<path class="vent" d="'.$this->line([$x2, $v, $z + $h * 0.32], [$x2, $v, $z + $h * 0.68]).'"/>';
        }

        return $svg.'</g>';
    }

    /** Blurred contact shadow under a footprint, nudged away from the light. */
    public function softShadow(float $x, float $y, float $w, float $d, float $z = 0, float $grow = 0.5, string $class = 'soft-shadow'): string
    {
        $o = 0.45;

        return '<polygon class="'.$class.'" points="'.$this->poly([
            [$x - $grow + $o, $y - $grow + $o, $z], [$x + $w + $grow + $o, $y - $grow + $o, $z],
            [$x + $w + $grow + $o, $y + $d + $grow + $o, $z], [$x - $grow + $o, $y + $d + $grow + $o, $z],
        ]).'"/>';
    }

    /**
     * A label chip in screen space: a small white card with a marker square,
     * a title and an optional second line. $anchor says which edge sits at
     * ($sx, $sy): start, end or middle.
     */
    public function chip(float $sx, float $sy, string $title, ?string $sub = null, string $anchor = 'start', string $variant = ''): string
    {
        $tw = mb_strlen($title) * 7.0;
        $sw = $sub ? mb_strlen($sub) * 6.7 : 0;
        $w = round(max($tw, $sw) + 34, 1);
        $h = $sub ? 40 : 26;
        $x = match ($anchor) { 'end' => $sx - $w, 'middle' => $sx - $w / 2, default => $sx };
        $y = $sy - $h / 2;

        return '<g class="chip'.($variant ? ' chip--'.$variant : '').'">'
            .'<rect class="chip-bg" x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$h.'" rx="6"/>'
            .'<rect class="chip-dot" x="'.($x + 12).'" y="'.($y + 10).'" width="6" height="6" rx="1"/>'
            .'<text class="chip-t" x="'.($x + 24).'" y="'.($y + 17).'">'.e($title).'</text>'
            .($sub ? '<text class="chip-s" x="'.($x + 24).'" y="'.($y + 31).'">'.e($sub).'</text>' : '')
            .'</g>';
    }

    /** Leader line from a point on the drawing, with a ringed dot at the drawing end. */
    public function leader(float $sx, float $sy, string $path): string
    {
        return '<path class="leader" d="M'.$sx.','.$sy.$path.'"/>'
            .'<circle class="leader-dot" cx="'.$sx.'" cy="'.$sy.'" r="2.6"/>';
    }

    /** Flat floor line (z = 0) between two world points, for wiring. */
    public function wire(array $a, array $b, string $class = 'wire'): string
    {
        return '<path class="'.$class.'" d="'.$this->line([$a[0], $a[1], $a[2] ?? 0], [$b[0], $b[1], $b[2] ?? 0]).'"/>';
    }
}
