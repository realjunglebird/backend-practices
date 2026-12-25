<?php
declare(strict_types=1);

namespace App\Presentation;

use App\Application\Port\ChartRenderer;
use App\Application\Port\FileStorage;
use App\Application\Port\FixtureGenerator;
use App\Application\Port\Translator;
use App\Domain\Repository\DocumentRepository;
use App\Domain\Repository\OrderRepository;
use App\Domain\Repository\PreferencesRepository;
use App\Domain\Repository\UserRepository;
use App\Infrastructure\Charts\GdWatermarkChartRenderer;
use App\Infrastructure\Charts\PhPlotChartRenderer;
use App\Infrastructure\Database\Connection;
use App\Infrastructure\Database\MysqliDocumentRepository;
use App\Infrastructure\Database\MysqliOrderRepository;
use App\Infrastructure\Database\MysqliPreferencesRepository;
use App\Infrastructure\Database\MysqliUserRepository;
use App\Infrastructure\Fixtures\FakerFixtureGenerator;
use App\Infrastructure\I18n\ArrayTranslator;
use App\Infrastructure\Storage\LocalFileStorage;
use App\Presentation\View\ViewRenderer;

final class Container
{
    private array $instances = [];

    public function __construct(private string $basePath) {}

    public function db(): \mysqli
    {
        return $this->instances['db'] ??= Connection::create();
    }

    public function users(): UserRepository
    {
        return $this->instances['users'] ??= new MysqliUserRepository($this->db());
    }

    public function orders(): OrderRepository
    {
        return $this->instances['orders'] ??= new MysqliOrderRepository($this->db());
    }

    public function preferences(): PreferencesRepository
    {
        return $this->instances['prefs'] ??= new MysqliPreferencesRepository($this->db());
    }

    public function documents(): DocumentRepository
    {
        return $this->instances['docs'] ??= new MysqliDocumentRepository($this->db());
    }

    public function translator(): Translator
    {
        return $this->instances['translator'] ??= new ArrayTranslator();
    }

    public function storage(): FileStorage
    {
        return $this->instances['storage'] ??= new LocalFileStorage($this->basePath . '/uploads');
    }

    public function fixtures(): FixtureGenerator
    {
        return $this->instances['fixtures'] ??= new FakerFixtureGenerator($this->db());
    }

    public function charts(): ChartRenderer
    {
        return $this->instances['charts'] ??= new GdWatermarkChartRenderer(
            new PhPlotChartRenderer($this->basePath . '/vendor')
        );
    }

    public function views(): ViewRenderer
    {
        return $this->instances['views'] ??= new ViewRenderer($this->basePath . '/templates');
    }

    public function chartsDir(): string
    {
        return $this->basePath . '/charts';
    }
}
