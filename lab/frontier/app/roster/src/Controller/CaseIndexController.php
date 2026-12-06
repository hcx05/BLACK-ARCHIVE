<?php

namespace App\Controller;

use App\Content\RosterContent;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cases')]
final class CaseIndexController extends AbstractController
{
    public function __construct(private readonly RosterContent $content)
    {
    }

    #[Route('', name: 'case_index', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $query = (string) $request->query->get('q', '');

        return $this->render('cases/index.html.twig', [
            'page' => 'case_index',
            'query' => $query,
            'results' => $this->content->search($query),
        ]);
    }

    #[Route('/{caseRef}', name: 'case_show', methods: ['GET'], requirements: ['caseRef' => 'OCPA-R\d+-\d{5}'])]
    public function show(string $caseRef): Response
    {
        $record = $this->content->findCase($caseRef);
        if ($record === null) {
            throw $this->createNotFoundException();
        }

        return $this->render('cases/show.html.twig', [
            'page' => 'case_index',
            'record' => $record,
        ]);
    }
}
