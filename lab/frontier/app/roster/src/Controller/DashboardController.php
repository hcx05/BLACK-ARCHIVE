<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    /** Notice-board dates, newest first; the text for each lives in the content pack. */
    private const NOTICE_DATES = [
        'notice_1' => '2555-03-19',
        'notice_2' => '2555-03-18',
        'notice_3' => '2555-03-14',
        'notice_4' => '2555-03-11',
        'notice_5' => '2555-03-09',
        'notice_6' => '2555-03-06',
        'notice_7' => '2555-02-27',
        'notice_8' => '2555-02-19',
    ];

    public function __construct(
        // Host-published webmail port: the container only knows its own
        // internal port (8025), not which host port compose maps it to.
        #[Autowire(env: 'WEBMAIL_PORT')]
        private readonly string $webmailPort,
    ) {
    }

    #[Route('/', name: 'dashboard', methods: ['GET'])]
    public function __invoke(Request $request): Response
    {
        return $this->render('dashboard.html.twig', [
            'page' => 'dashboard',
            'stats' => [
                ['num' => 142, 'key' => 'stat_active_cases'],
                ['num' => 38, 'key' => 'stat_closed_quarter'],
                ['num' => 6, 'key' => 'stat_pending_review'],
                ['num' => 3, 'key' => 'stat_open_tickets'],
            ],
            'notices' => self::NOTICE_DATES,
            'webmail_url' => sprintf('http://%s:%s/', $request->getHost(), $this->webmailPort),
        ]);
    }
}
