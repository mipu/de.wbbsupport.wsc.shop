<?php

namespace wcf\system\invoice;

/**
 * Minimaler PDF-1.4-Writer ohne externe Abhängigkeiten.
 */
final class SimplePdfDocument
{
    private const PAGE_WIDTH = 595.28;

    private const PAGE_HEIGHT = 841.89;

    private const MARGIN = 50;

    /** @var list<string> */
    private array $pages = [];

    private int $pageIndex = -1;

    private float $cursorY = 0;

    private int $fontSize = 11;

    public function __construct()
    {
        $this->addPage();
    }

    public function addPage(): void
    {
        $this->pages[] = '';
        $this->pageIndex++;
        $this->cursorY = self::PAGE_HEIGHT - self::MARGIN;
    }

    public function getCursorY(): float
    {
        return $this->cursorY;
    }

    public function moveDown(float $amount): void
    {
        $this->cursorY -= $amount;
        if ($this->cursorY < self::MARGIN) {
            $this->addPage();
        }
    }

    public function text(float $x, float $y, string $text, int $size = 11, bool $bold = false): void
    {
        $font = $bold ? '/F2' : '/F1';
        $encoded = $this->escape($text);
        $this->pages[$this->pageIndex] .= \sprintf(
            "BT %s %.2F Tf %.2F %.2F Td (%s) Tj ET\n",
            $font,
            $size,
            $x,
            $y,
            $encoded
        );
    }

    public function writeLine(string $text, int $size = 11, bool $bold = false, float $x = self::MARGIN): void
    {
        $this->text($x, $this->cursorY, $text, $size, $bold);
        $this->moveDown($size + 4);
    }

    /**
     * @return list<string>
     */
    public function wrapText(string $text, int $maxChars = 90): array
    {
        $text = \preg_replace('/\s+/u', ' ', \trim($text)) ?? '';
        if ($text === '') {
            return [];
        }

        $lines = [];
        while (\strlen($text) > $maxChars) {
            $break = \strrpos(\substr($text, 0, $maxChars + 1), ' ');
            if ($break === false) {
                $break = $maxChars;
            }
            $lines[] = \substr($text, 0, $break);
            $text = \ltrim(\substr($text, $break));
        }
        if ($text !== '') {
            $lines[] = $text;
        }

        return $lines;
    }

    public function writeParagraph(string $text, int $size = 10, float $x = self::MARGIN, int $maxChars = 90): void
    {
        foreach ($this->wrapText($text, $maxChars) as $line) {
            $this->writeLine($line, $size, false, $x);
        }
    }

    public function horizontalRule(float $x1 = self::MARGIN, ?float $x2 = null): void
    {
        $this->line($x1, $this->cursorY + 2, $x2 ?? (self::PAGE_WIDTH - self::MARGIN), $this->cursorY + 2);
        $this->moveDown(8);
    }

    public function line(float $x1, float $y1, float $x2, float $y2): void
    {
        $this->pages[$this->pageIndex] .= \sprintf(
            "%.2F %.2F m %.2F %.2F l S\n",
            $x1,
            $y1,
            $x2,
            $y2
        );
    }

    public function fillRect(float $x, float $y, float $width, float $height, float $gray = 0.92): void
    {
        $this->pages[$this->pageIndex] .= \sprintf(
            "%.3F g %.2F %.2F %.2F %.2F re f 0 g\n",
            $gray,
            $x,
            $y,
            $width,
            $height
        );
    }

    public function textRight(float $rightX, float $y, string $text, int $size = 11, bool $bold = false): void
    {
        $encoded = $this->escape($text);
        $approxWidth = \strlen($encoded) * $size * 0.5;
        $this->text($rightX - $approxWidth, $y, $text, $size, $bold);
    }

    public function setCursorY(float $y): void
    {
        $this->cursorY = $y;
    }

    public function render(): string
    {
        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $pageKids = [];
        $nextId = 5;

        foreach ($this->pages as $content) {
            $contentId = $nextId++;
            $pageId = $nextId++;
            $stream = "q\n" . $content . "Q\n";
            $objects[$contentId] = '<< /Length ' . \strlen($stream) . " >>\nstream\n" . $stream . "endstream";
            $objects[$pageId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '
                . self::PAGE_WIDTH . ' ' . self::PAGE_HEIGHT
                . '] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents '
                . $contentId . " 0 R >>";
            $pageKids[] = $pageId . ' 0 R';
        }

        $objects[2] = '<< /Type /Pages /Kids [' . \implode(' ', $pageKids) . '] /Count ' . \count($pageKids) . ' >>';

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        $maxId = \max(\array_keys($objects));
        \ksort($objects);

        for ($id = 1; $id <= $maxId; $id++) {
            if (!isset($objects[$id])) {
                continue;
            }
            $offsets[$id] = \strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $objects[$id] . "\nendobj\n";
        }

        $xrefOffset = \strlen($pdf);
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($id = 1; $id <= $maxId; $id++) {
            $pdf .= \sprintf("%010d 00000 n \n", $offsets[$id] ?? 0);
        }
        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\nstartxref\n" . $xrefOffset . "\n%%EOF";

        return $pdf;
    }

    private function escape(string $text): string
    {
        if (\function_exists('mb_convert_encoding')) {
            $converted = @\mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
            if ($converted !== false) {
                $text = $converted;
            }
        }

        return \str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }
}
