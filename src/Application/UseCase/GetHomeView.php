<?php
declare(strict_types=1);

namespace App\Application\UseCase;

use App\Domain\Repository\OrderRepository;
use App\Domain\Repository\PreferencesRepository;
use App\Domain\Repository\UserRepository;
use App\Application\Port\Translator;
use App\Domain\Exception\DocumentNotFound;

final class GetHomeView
{
    public function __construct(
        private UserRepository $users,
        private OrderRepository $orders,
        private PreferencesRepository $preferences,
        private Translator $translator
    ) {}

    public function execute(int $userId): array
    {
        $user = $this->users->find($userId);
        if ($user === null) {
            throw new DocumentNotFound('Пользователь не найден');
        }
        $prefs = $this->preferences->forUser($userId);

        return [
            'user'        => $user,
            'preferences' => $prefs,
            'users'       => $this->users->all(),
            'orders'      => $this->orders->all(),
            't'           => $this->translator->all($prefs->language),
        ];
    }
}
