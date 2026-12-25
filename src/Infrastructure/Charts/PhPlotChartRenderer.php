<?php
declare(strict_types=1);

namespace App\Infrastructure\Charts;

use App\Application\Port\ChartRenderer;
use App\Infrastructure\Support\Translit;

/** Отвечает только за построение графика средствами PHPlot. Оформление — в декораторе. */
final class PhPlotChartRenderer implements ChartRenderer
{
    public function __construct(string $vendorDir, private int $width = 900, private int $height = 520)
    {
        require_once $vendorDir . '/phplot/phplot/src/phplot.php';
    }

    public function render(array $rows, string $title, string $type, string $targetPath): string
    {
        if ($rows === []) {
            throw new \RuntimeException('Нет данных для графика: ' . $title);
        }

        $class = $this->resolvePlotClass();
        $plot = new $class($this->width, $this->height);

        $plot->SetFileFormat('png');
        $plot->SetDataType('text-data');
        $plot->SetDataValues($this->latinRows($rows));
        $plot->SetPlotType($type);

        $this->apply($plot, 'SetUseTTF', [false]);
        $this->apply($plot, 'SetIsInline', [true]);
        $this->apply($plot, 'SetPrintImage', [false]);
        $this->apply($plot, 'SetImageBorderType', ['plain']);
        $this->apply($plot, 'SetBackgroundColor', ['white']);

        switch ($type) {
            case 'area':
            case 'squared':
                $this->apply($plot, 'SetDataColors', [[[46, 204, 113]]]);
                $this->apply($plot, 'SetLineWidths', [2]);
                break;
            case 'lines':
                $this->apply($plot, 'SetDataColors', [[[52, 152, 219]]]);
                $this->apply($plot, 'SetLineWidths', [2]);
                break;
            default:
                $this->apply($plot, 'SetDataColors', [[[52, 152, 219]]]);
        }
        $this->apply($plot, 'SetXDataLabelAngle', [90]);

        // Deprecated-сообщения PHP 8.4 не должны попасть в буфер с PNG
        $reporting = error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        $display = ini_set('display_errors', '0');
        try {
            ob_start();
            $plot->DrawGraph();
            ob_end_clean();

            ob_start();
            $plot->PrintImage();
            $png = ob_get_clean();
        } finally {
            error_reporting($reporting);
            ini_set('display_errors', (string)$display);
        }

        if (@file_put_contents($targetPath, $png) === false) {
            throw new \RuntimeException('Не удалось записать график: ' . $targetPath);
        }

        return $targetPath;
    }

    private function resolvePlotClass(): string
    {
        foreach (['\\Phplot\\Phplot\\phplot', '\\Phplot\\Phplot\\PHPlot', '\\phplot', '\\PHPlot'] as $class) {
            if (class_exists($class)) {
                return $class;
            }
        }
        throw new \RuntimeException('Класс PHPlot не найден.');
    }

    private function apply(object $plot, string $method, array $args): void
    {
        if (method_exists($plot, $method)) {
            $plot->$method(...$args);
        }
    }

    private function latinRows(array $rows): array
    {
        $out = [];
        foreach ($rows as $row) {
            $out[] = array_merge([Translit::toAscii((string)$row[0])], array_slice($row, 1));
        }

        return $out;
    }
}
