<?php
namespace App;

require_once __DIR__ . '/../vendor/phplot/phplot/src/phplot.php';

class ChartBuilder
{
    private array $data;
    private string $title;
    private string $type;
    private string $watermarkText;
    private string $font;

    private int $w = 900;
    private int $h = 520;
    private int $header = 60;   // полоса сверху под русский заголовок

    public function __construct(array $data, string $title, string $type = 'lines')
    {
        $this->data  = $data;
        $this->title = $title;
        $this->type  = $type;
        $this->watermarkText = 'Сазонов Егор Сергеевич, ИКБО-23-24';
        $this->font = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';
    }

    /** В v8 класс лежит в namespace Phplot\Phplot, в старых версиях — глобальный PHPlot */
    private function resolvePlotClass(): string
    {
        foreach (['\\Phplot\\Phplot\\phplot', '\\Phplot\\Phplot\\PHPlot', '\\phplot', '\\PHPlot'] as $c) {
            if (class_exists($c)) {
                return $c;
            }
        }
        throw new \RuntimeException('Класс PHPlot не найден.');
    }

    /** Вызов необязательных настроек без риска упасть на отсутствующем методе */
    private function apply($plot, string $method, array $args): void
    {
        if (method_exists($plot, $method)) {
            $plot->$method(...$args);
        }
    }

    /** Встроенные шрифты GD однобайтовые, поэтому подписи осей транслитерируем */
    private static function translit(string $s): string
    {
        static $map = null;
        if ($map === null) {
            $ru = preg_split('//u', 'абвгдеёжзийклмнопрстуфхцчшщъыьэюя', -1, PREG_SPLIT_NO_EMPTY);
            $RU = preg_split('//u', 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ', -1, PREG_SPLIT_NO_EMPTY);
            $en = ['a','b','v','g','d','e','e','zh','z','i','y','k','l','m','n','o','p',
                   'r','s','t','u','f','h','ts','ch','sh','sch','','y','','e','yu','ya'];
            $map = array_combine($ru, $en) + array_combine($RU, array_map('ucfirst', $en));
        }
        return preg_replace('/[^\x20-\x7E]/', '', strtr($s, $map));
    }

    private function latinData(): array
    {
        $rows = [];
        foreach ($this->data as $row) {
            $rows[] = array_merge([self::translit((string)$row[0])], array_slice($row, 1));
        }
        return $rows;
    }

    public function render(string $outputPath): string
    {
        $class = $this->resolvePlotClass();
        $plot  = new $class($this->w, $this->h);

        $plot->SetFileFormat('png');
        $plot->SetDataType('text-data');
        $plot->SetDataValues($this->latinData());
        $plot->SetPlotType($this->type);

        // TTF НЕ включаем: иначе PHPlot ищет отсутствующий benjamingothic.ttf
        $this->apply($plot, 'SetUseTTF', [false]);
        $this->apply($plot, 'SetIsInline', [true]);      // без HTTP-заголовков картинки
        $this->apply($plot, 'SetPrintImage', [false]);   // не выводить само
        $this->apply($plot, 'SetImageBorderType', ['plain']);
        $this->apply($plot, 'SetBackgroundColor', ['white']);

        switch ($this->type) {
            case 'area':
            case 'squared':
                $this->apply($plot, 'SetDataColors', [[[46, 204, 113]]]);   // зелёная заливка
                $this->apply($plot, 'SetLineWidths', [2]);
                $this->apply($plot, 'SetXDataLabelAngle', [90]);
                break;

            case 'points':
                $this->apply($plot, 'SetDataColors', [[[231, 76, 60]]]);    // красные маркеры
                $this->apply($plot, 'SetPointShapes', ['diamond']);
                $this->apply($plot, 'SetPointSizes', [10]);
                $this->apply($plot, 'SetXDataLabelAngle', [90]);
                break;

            case 'lines':
                $this->apply($plot, 'SetDataColors', [[[52, 152, 219]]]);   // синяя линия
                $this->apply($plot, 'SetLineWidths', [2]);
                $this->apply($plot, 'SetXDataLabelAngle', [90]);
                break;

            default: // bars и прочие
                $this->apply($plot, 'SetDataColors', [[[52, 152, 219]]]);
                $this->apply($plot, 'SetXDataLabelAngle', [90]);
                break;
        }

        // Deprecated-сообщения PHP 8.4 не должны попасть в буфер с PNG
        $oldReporting = error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        $oldDisplay   = ini_set('display_errors', '0');

        try {
            ob_start();
            $plot->DrawGraph();
            ob_end_clean();          // выбрасываем любой посторонний вывод

            ob_start();
            $plot->PrintImage();
            $png = ob_get_clean();   // здесь только байты картинки
        } finally {
            error_reporting($oldReporting);
            ini_set('display_errors', (string)$oldDisplay);
        }

        $chart = @imagecreatefromstring($png);
        if (!$chart) {
            throw new \RuntimeException('PHPlot не вернул корректный PNG.');
        }

        // Собираем итоговое полотно: полоса под заголовок + сам график
        $finalH = $this->h + $this->header;
        $final  = imagecreatetruecolor($this->w, $finalH);
        $white  = imagecolorallocate($final, 255, 255, 255);
        imagefilledrectangle($final, 0, 0, $this->w, $finalH, $white);
        imagecopy($final, $chart, 0, $this->header, 0, 0, imagesx($chart), imagesy($chart));
        imagedestroy($chart);

        imagealphablending($final, true);
        imagesavealpha($final, true);

        // Русский заголовок — через TTF (GD, а не PHPlot)
        $this->drawLabel($final, $this->title, 20, [44, 62, 80], 40, 0);
        // Личный полупрозрачный водяной знак
        $this->drawLabel($final, $this->watermarkText, 26, [90, 90, 90], $finalH - 30, 90);

        imagepng($final, $outputPath);
        imagedestroy($final);

        return $outputPath;
    }

    /** alpha: 0 — непрозрачный, 127 — невидимый; 90 ≈ 30% видимости */
    private function drawLabel($img, string $text, int $size, array $rgb, int $y, int $alpha): void
    {
        $color = imagecolorallocatealpha($img, $rgb[0], $rgb[1], $rgb[2], $alpha);

        if (is_file($this->font)) {
            $box = imagettfbbox($size, 0, $this->font, $text);
            $tw  = $box[2] - $box[0];
            $x   = (int)((imagesx($img) - $tw) / 2);
            imagettftext($img, $size, 0, $x, $y, $color, $this->font, $text);
        } else {
            $f = 5;
            $t = self::translit($text);
            $tw = imagefontwidth($f) * strlen($t);
            $x  = (int)((imagesx($img) - $tw) / 2);
            imagestring($img, $f, $x, max(0, $y - 14), $t, $color);
        }
    }
}
