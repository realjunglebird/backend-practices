<?php
declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\Port\Translator;
use App\Application\UseCase\GetDocumentFile;
use App\Application\UseCase\GetDocuments;
use App\Application\UseCase\UploadDocument;
use App\Domain\Enum\Language;
use App\Domain\Exception\DocumentNotFound;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Presentation\View\ViewRenderer;

final class DocumentController
{
    public function __construct(
        private UploadDocument $upload,
        private GetDocuments $documents,
        private GetDocumentFile $file,
        private ViewRenderer $renderer,
        private Translator $translator
    ) {}

    public function upload(Request $request, int $userId): Response
    {
        $message = '';
        if ($request->isPost() && isset($request->files['pdf_file'])) {
            $message = $this->upload->execute($userId, $request->files['pdf_file']);
        }

        return Response::html($this->render('upload', 'upload_pdf', [
            'message' => $message,
        ]));
    }

    public function list(Request $request, int $userId): Response
    {
        return Response::html($this->render('files', 'my_files', [
            'documents' => $this->documents->execute($userId),
        ]));
    }

    public function download(Request $request, int $userId): Response
    {
        try {
            $file = $this->file->execute($request->queryInt('id'), $userId);
        } catch (DocumentNotFound) {
            return Response::text('Файл не найден или доступ запрещен.', 404);
        }

        return Response::pdf($file['path'], $file['name']);
    }

    private function render(string $template, string $headingKey, array $data): string
    {
        $lang = Language::fromOrDefault($_SESSION['user_lang'] ?? null);
        $t = $this->translator->all($lang);

        return $this->renderer->render($template, $data + [
            'title'   => $t[$headingKey],
            'heading' => $t[$headingKey],
            'lang'    => $lang->value,
            'theme'   => $_SESSION['user_theme'] ?? 'light',
            't'       => $t,
        ]);
    }
}
