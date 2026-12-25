<?php
declare(strict_types=1);

namespace App\Presentation;

use App\Application\UseCase\BuildStatistics;
use App\Application\UseCase\GetDocumentFile;
use App\Application\UseCase\GetDocuments;
use App\Application\UseCase\GetHomeView;
use App\Application\UseCase\UpdatePreferences;
use App\Application\UseCase\UploadDocument;
use App\Presentation\Controller\DocumentController;
use App\Presentation\Controller\HomeController;
use App\Presentation\Controller\StatisticsController;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;

final class Kernel
{
    /** Учебная авторизация: как и в ПР4, работаем от лица пользователя с id = 1. */
    private const CURRENT_USER_ID = 1;

    public function __construct(private Container $c) {}

    public function handle(string $route): Response
    {
        $request = Request::fromGlobals();
        $userId = self::CURRENT_USER_ID;

        return match ($route) {
            'home' => (new HomeController(
                new GetHomeView($this->c->users(), $this->c->orders(), $this->c->preferences(), $this->c->translator()),
                new UpdatePreferences($this->c->preferences()),
                $this->c->views()
            ))->handle($request, $userId),

            'statistics' => (new StatisticsController(
                new BuildStatistics($this->c->orders(), $this->c->fixtures(), $this->c->charts(), $this->c->chartsDir()),
                $this->c->views(),
                $this->c->translator()
            ))->handle($request, $userId),

            'upload', 'files', 'download' => $this->documents()->{$route === 'files' ? 'list' : $route}($request, $userId),

            default => Response::text('Страница не найдена', 404),
        };
    }

    private function documents(): DocumentController
    {
        return new DocumentController(
            new UploadDocument($this->c->storage(), $this->c->documents()),
            new GetDocuments($this->c->documents()),
            new GetDocumentFile($this->c->documents(), $this->c->storage()),
            $this->c->views(),
            $this->c->translator()
        );
    }
}
