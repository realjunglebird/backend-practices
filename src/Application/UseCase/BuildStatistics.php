<?php
declare(strict_types=1);

namespace App\Application\UseCase;

use App\Application\Dto\StatisticsView;
use App\Application\Port\ChartRenderer;
use App\Application\Port\FixtureGenerator;
use App\Domain\Repository\OrderRepository;

final class BuildStatistics
{
    private const MIN_ORDERS = 50;
    private const FIXTURES   = 60;

    public function __construct(
        private OrderRepository $orders,
        private FixtureGenerator $fixtures,
        private ChartRenderer $charts,
        private string $chartsDir
    ) {}

    public function execute(): StatisticsView
    {
        $count = $this->orders->count();
        if ($count < self::MIN_ORDERS) {
            $this->fixtures->generateOrders(self::FIXTURES);
            $count = $this->orders->count();
        }

        // 1. Линейный график: каркас из 6 месяцев, пропуски заполняем нулями
        $months = [];
        $first = strtotime(date('Y-m-01'));
        for ($i = 5; $i >= 0; $i--) {
            $months[date('Y-m', strtotime("-$i months", $first))] = 0.0;
        }
        foreach ($this->orders->salesByMonth() as $key => $total) {
            if (array_key_exists($key, $months)) {
                $months[$key] = $total;
            }
        }
        $rows = [];
        foreach ($months as $key => $total) {
            $rows[] = [$key, $total];
        }
        $this->charts->render($rows, 'Продажи по месяцам, руб.', 'lines', $this->chartsDir . '/sales_by_month.png');

        // 2. Столбчатый: все пять статусов, отсутствующие = 0
        $statuses = ['new' => 0, 'processing' => 0, 'shipped' => 0, 'delivered' => 0, 'cancelled' => 0];
        foreach ($this->orders->countByStatus() as $status => $c) {
            if (array_key_exists($status, $statuses)) {
                $statuses[$status] = $c;
            }
        }
        $rows = [];
        foreach ($statuses as $status => $c) {
            $rows[] = [$status, $c];
        }
        $this->charts->render($rows, 'Заказы по статусам, шт.', 'bars', $this->chartsDir . '/orders_by_status.png');

        // 3. Площадной: топ-5 товаров
        $top = $this->orders->topProducts(5);
        $this->charts->render($top, 'Топ-5 товаров по количеству', 'area', $this->chartsDir . '/top_products.png');

        return new StatisticsView(
            $count,
            $top,
            ['sales_by_month.png', 'orders_by_status.png', 'top_products.png'],
            time()
        );
    }
}
