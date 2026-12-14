<?php
/**
 * Générateur PDF minimal (une page A4, police Helvetica), sans bibliothèque externe.
 * Suffisant pour produire les attestations, relevés et conventions.
 *
 * Coordonnées en points (1 pt = 1/72 pouce), origine en haut à gauche.
 */
class SimplePdf
{
    public const WIDTH = 595.28;
    public const HEIGHT = 841.89;

    private array $ops = [];

    /** Écrit du texte. $align : 'L', 'C' ou 'R'. */
    public function text(float $x, float $y, string $text, float $size = 11, bool $bold = false, string $align = 'L'): void
    {
        $encoded = self::encode($text);
        if ($align !== 'L') {
            $width = self::textWidth($text, $size, $bold);
            $x = $align === 'C' ? $x - $width / 2 : $x - $width;
        }
        $font = $bold ? 'F2' : 'F1';
        $this->ops[] = sprintf('BT /%s %.2F Tf %.2F %.2F Td (%s) Tj ET', $font, $size, $x, self::HEIGHT - $y, $encoded);
    }

    /** Écrit un paragraphe avec retour à la ligne automatique. Retourne la position Y après le paragraphe. */
    public function paragraph(float $x, float $y, float $maxWidth, string $text, float $size = 11, float $lineHeight = 1.5, bool $bold = false): float
    {
        foreach (explode("\n", $text) as $rawLine) {
            $line = '';
            foreach (preg_split('/\s+/', trim($rawLine)) as $word) {
                $candidate = $line === '' ? $word : $line . ' ' . $word;
                if ($line !== '' && self::textWidth($candidate, $size, $bold) > $maxWidth) {
                    $this->text($x, $y, $line, $size, $bold);
                    $y += $size * $lineHeight;
                    $line = $word;
                } else {
                    $line = $candidate;
                }
            }
            $this->text($x, $y, $line, $size, $bold);
            $y += $size * $lineHeight;
        }
        return $y;
    }

    public function line(float $x1, float $y1, float $x2, float $y2, float $width = 0.8, array $rgb = [0.6, 0.65, 0.75]): void
    {
        $this->ops[] = sprintf('%.3F %.3F %.3F RG %.2F w %.2F %.2F m %.2F %.2F l S',
            $rgb[0], $rgb[1], $rgb[2], $width, $x1, self::HEIGHT - $y1, $x2, self::HEIGHT - $y2);
    }

    /** Rectangle plein. */
    public function rect(float $x, float $y, float $w, float $h, array $rgb): void
    {
        $this->ops[] = sprintf('%.3F %.3F %.3F rg %.2F %.2F %.2F %.2F re f 0 0 0 rg',
            $rgb[0], $rgb[1], $rgb[2], $x, self::HEIGHT - $y - $h, $w, $h);
    }

    public function setTextColor(array $rgb): void
    {
        $this->ops[] = sprintf('%.3F %.3F %.3F rg', $rgb[0], $rgb[1], $rgb[2]);
    }

    /** Retourne le contenu binaire du fichier PDF. */
    public function output(string $title = 'Document'): string
    {
        $content = implode("\n", $this->ops);

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => sprintf('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>', self::WIDTH, self::HEIGHT),
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            6 => '<< /Length ' . strlen($content) . " >>\nstream\n" . $content . "\nendstream",
            7 => '<< /Title (' . self::encode($title) . ') /Producer (E-Scolarite) /CreationDate (D:' . date('YmdHis') . ') >>',
        ];

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];
        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= $num . " 0 obj\n" . $body . "\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= 'trailer << /Size ' . (count($objects) + 1) . " /Root 1 0 R /Info 7 0 R >>\nstartxref\n" . $xref . "\n%%EOF";

        return $pdf;
    }

    /** Conversion UTF-8 → Windows-1252 (accents français) + échappement PDF. */
    private static function encode(string $text): string
    {
        $text = str_replace(['’', '‘', '–', '—'], ["'", "'", '-', '-'], $text);
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT', $text);
        if ($converted === false) {
            $converted = mb_convert_encoding($text, 'Windows-1252', 'UTF-8');
        }
        return strtr($converted, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)', "\r" => '', "\n" => ' ']);
    }

    /** Largeur approximative d'un texte en Helvetica. */
    public static function textWidth(string $text, float $size, bool $bold = false): float
    {
        $narrow = 'iljtfrI.,;:\'|!() ';
        $wide = 'mwMW@%';
        $width = 0.0;
        foreach (mb_str_split($text) as $char) {
            if (str_contains($narrow, $char)) {
                $width += 0.30;
            } elseif (str_contains($wide, $char)) {
                $width += 0.85;
            } elseif (ctype_upper($char) || ctype_digit($char)) {
                $width += 0.65;
            } else {
                $width += 0.53;
            }
        }
        return $width * $size * ($bold ? 1.06 : 1.0);
    }
}
