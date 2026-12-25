<?php
declare(strict_types=1);

namespace App\Infrastructure\I18n;

use App\Application\Port\Translator;
use App\Domain\Enum\Language;

final class ArrayTranslator implements Translator
{
    private const DICT = [
        'ru' => [
            'welcome' => 'Добро пожаловать', 'settings' => 'Настройки профиля',
            'theme' => 'Тема оформления', 'language' => 'Язык', 'save' => 'Сохранить',
            'upload_pdf' => 'Загрузить PDF документ', 'my_files' => 'Мои документы',
            'file_name' => 'Имя файла', 'upload_date' => 'Дата загрузки',
            'download' => 'Скачать', 'no_files' => 'У вас пока нет загруженных файлов.',
            'home' => 'Главная', 'statistics' => 'Статистика',
            'delivery' => 'Доставка', 'contacts' => 'Контакты',
        ],
        'en' => [
            'welcome' => 'Welcome', 'settings' => 'Profile Settings',
            'theme' => 'Theme', 'language' => 'Language', 'save' => 'Save',
            'upload_pdf' => 'Upload PDF Document', 'my_files' => 'My Documents',
            'file_name' => 'File Name', 'upload_date' => 'Upload Date',
            'download' => 'Download', 'no_files' => 'You have no uploaded files yet.',
            'home' => 'Home', 'statistics' => 'Statistics',
            'delivery' => 'Delivery', 'contacts' => 'Contacts',
        ],
    ];

    public function all(Language $language): array
    {
        return self::DICT[$language->value] ?? self::DICT['ru'];
    }
}
