<?php
declare(strict_types=1);

namespace App\Infrastructure\Charts;

use App\Application\Port\ChartRenderer;
use App\Infrastructure\Support\Translit;

/** Декоратор: добавляет полосу заголовка и личный полупрозрачный водяной знак средствами GD. */
final class GdWatermarkChartRenderer implements ChartRenderer
{
    private const FONT = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';
    private const HEADER = 60;

    public function __construct(
        private ChartRenderer $inner,
        private string $watermark = 'Сазонов Егор Сергеевич, ИКБО-23-24'
    ) {}

    public function render(array $rows, string $title, string $type, string $targetPath): string
    {
        $this->inner->render($rows, $title, $type, $targetPath);

        $chart = @imagecreatefrompng($targetPath);
        if (!$chart) {
            throw new \RuntimeException('PHPlot не вернул корректный PNG.');
        }

        $width = imagesx($chart);
        $height = imagesy($chart) + self::HEADER;

        $canvas = imagecreatetruecolor($width, $height);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle($canvas, 0, 0, $width, $height, $white);
        imagecopy($canvas, $chart, 0, self::HEADER, 0, 0, imagesx($chart), imagesy($chart));
        imagedestroy($chart);

        imagealphablending($canvas, true);
        imagesavealpha($canvas, true);

        $this->label($canvas, $title, 20, [44, 62, 80], 40, 0);
        $this->label($canvas, $this->watermark, 26, [90, 90, 90], $height - 30, 90);

        imagepng($canvas, $targetPath);
        imagedestroy($canvas);

        return $targetPath;
    }

    private function label($image, string $text, int $size, array $rgb, int $y, int $alpha): void
    {
        $color = imagecolorallocatealpha($image, $rgb[0], $rgb[1], $rgb[2], $alpha);

        if (is_file(self::FONT)) {
            $box = imagettfbbox($size, 0, self::FONT, $text);
            $x = (int)((imagesx($image) - ($box[2] - $box[0])) / 2);
            imagettftext($image, $size, 0, $x, $y, $color, self::FONT, $text);
            return;
        }

        $ascii = Translit::toAscii($text);
        $x = (int)((imagesx($image) - imagefontwidth(5) * strlen($ascii)) / 2);
        imagestring($image, 5, $x, max(0, $y - 14), $ascii, $color);
    }
}
