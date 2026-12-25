<?php
declare(strict_types=1);

namespace App\Presentation\View;

final class ViewRenderer
{
    public function __construct(private string $templatesDir) {}

    public function render(string $template, array $data): string
    {
        $content = $this->capture($template, $data);

        return $this->capture('layout', $data + ['content' => $content]);
    }

    public static function e(string|int|float|null $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    private function capture(string $template, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require $this->templatesDir . '/' . $template . '.php';

        return (string)ob_get_clean();
    }
}
