<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TicketController extends AbstractController
{
    /** Tickets authored by T. Reyes get the author card above them. */
    private const REYES_FILES = [
        'welcome.txt',
        'todo.txt',
        'credential_rotation_status.txt',
        't_reyes_annual_review_2546.txt',
    ];

    public function __construct(
        #[Autowire('%kernel.project_dir%/public/notes')]
        private readonly string $notesDir,
    ) {
    }

    #[Route('/tickets/{file}', name: 'tickets', methods: ['GET'], defaults: ['file' => 'welcome.txt'])]
    public function __invoke(string $file): Response
    {
        // basename() strips any directory component, so ../ traversal
        // collapses to a lookup inside notes/ instead of escaping it.
        $name = basename($file);
        $path = $this->notesDir.'/'.$name;
        $body = is_file($path) ? file_get_contents($path) : null;

        return $this->render('tickets.html.twig', [
            'page' => 'tickets',
            'file' => $name,
            'body' => $body,
            'show_author' => in_array($name, self::REYES_FILES, true),
        ], new Response(status: $body === null ? 404 : 200));
    }
}
