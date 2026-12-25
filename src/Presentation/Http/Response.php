<?php
declare(strict_types=1);

namespace App\Presentation\Http;

final class Response
{
    private ?string $filePath = null;

    public function __construct(
        private string $body = '',
        private int $status = 200,
        private array $headers = []
    ) {}

    public static function html(string $body): self { return new self($body); }

    public static function text(string $body, int $status = 200): self
    {
        return new self($body, $status, ['Content-Type: text/plain; charset=utf-8']);
    }

    public static function pdf(string $path, string $name): self
    {
        $response = new self('', 200, [
            'Content-Type: application/pdf',
            'Content-Disposition: attachment; filename="' . $name . '"',
            'Content-Length: ' . filesize($path),
        ]);
        $response->filePath = $path;

        return $response;
    }

    public function send(): void
    {
        http_response_code($this->status);
        foreach ($this->headers as $header) {
            header($header);
        }
        if ($this->filePath !== null) {
            readfile($this->filePath);
            return;
        }
        echo $this->body;
    }
}
