<?php
declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\Port\Translator;
use App\Application\UseCase\BuildStatistics;
use App\Domain\Enum\Language;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Presentation\View\ViewRenderer;

final class StatisticsController
{
    public function __construct(
        private BuildStatistics $statistics,
        private ViewRenderer $renderer,
        private Translator $translator
    ) {}

    public function handle(Request $request, int $userId): Response
    {
        $dto = $this->statistics->execute();
        $lang = Language::fromOrDefault($_SESSION['user_lang'] ?? null);

        return Response::html($this->renderer->render('statistics', [
            'title'   => 'Статистика - Маркетплейс',
            'heading' => 'Статистика маркетплейса',
            'lang'    => $lang->value,
            'theme'   => $_SESSION['user_theme'] ?? 'light',
            't'       => $this->translator->all($lang),
            'dto'     => $dto,
        ]));
    }
}
