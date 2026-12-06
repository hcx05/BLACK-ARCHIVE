<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Case File Intake - the only channel for adding documentation to a case
 * once it has been closed. Scan stations on the intake floor post straight
 * to this endpoint, so there is no form/CSRF layer in front of it.
 */
final class IntakeController extends AbstractController
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/public/uploads')]
        private readonly string $uploadDir,
    ) {
    }

    #[Route('/intake', name: 'intake', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $result = null;

        if ($request->isMethod('POST')) {
            $result = $this->handleUpload($request->files->get('file'));
        }

        return $this->render('intake.html.twig', [
            'page' => 'intake',
            'result' => $result,
        ]);
    }

    private function handleUpload(mixed $file): array
    {
        if (!$file instanceof UploadedFile || !$file->isValid()) {
            return ['status' => 'failed'];
        }

        // Ported as-is from the v2 terminal (SEC-1188): reject anything that
        // isn't a decodable scanned image. The extension allowlist / rename
        // half of that finding was closed "won't fix" (see Systems todo.txt),
        // and scan stations rely on their original filenames being kept.
        if (@getimagesize($file->getPathname()) === false) {
            return ['status' => 'rejected'];
        }

        $name = $file->getClientOriginalName();
        try {
            $stored = $file->move($this->uploadDir, $name);
        } catch (FileException) {
            return ['status' => 'failed'];
        }

        return ['status' => 'indexed', 'name' => $stored->getFilename()];
    }
}
