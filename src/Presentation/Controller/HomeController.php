<?php
declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\UseCase\GetHomeView;
use App\Application\UseCase\UpdatePreferences;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Presentation\View\ViewRenderer;

final class HomeController
{
    public function __construct(
        private GetHomeView $view,
        private UpdatePreferences $update,
        private ViewRenderer $renderer
    ) {}

    public function handle(Request $request, int $userId): Response
    {
        if ($request->isPost() && $request->post('save_settings') !== null) {
            $this->update->execute($userId, $request->post('theme'), $request->post('language'));
        }

        $data = $this->view->execute($userId);
        $_SESSION['user_theme'] = $data['preferences']->theme->value;
        $_SESSION['user_lang'] = $data['preferences']->language->value;

        return Response::html($this->renderer->render('home', $data + [
            'title'   => 'Маркетплейс - Главная',
            'heading' => $data['t']['welcome'] . ', ' . $data['user']->name . '!',
            'lang'    => $data['preferences']->language->value,
            'theme'   => $data['preferences']->theme->value,
        ]));
    }
}
