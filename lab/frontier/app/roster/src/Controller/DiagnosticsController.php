<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Process\Process;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Legacy ping tool carried over from the ROSTER migration. The v2 version
 * built a shell string and only filtered semicolons (SEC-1188); this one
 * validates against a hostname/IP shape and never touches a shell at all.
 */
final class DiagnosticsController extends AbstractController
{
    private const HOST_PATTERN = '/^[a-zA-Z0-9.\-]+$/';

    #[Route('/diagnostics', name: 'diagnostics', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $host = null;
        $output = null;
        $invalid = false;

        if ($request->isMethod('POST')) {
            $host = (string) $request->request->get('host', '');
            if (preg_match(self::HOST_PATTERN, $host) === 1) {
                $process = new Process(['ping', '-c', '3', $host]);
                $process->setTimeout(20);
                $process->run();
                $output = $process->getOutput().$process->getErrorOutput();
            } else {
                $invalid = true;
            }
        }

        return $this->render('diagnostics.html.twig', [
            'page' => 'diagnostics',
            'host' => $host,
            'output' => $output,
            'invalid' => $invalid,
        ]);
    }
}
