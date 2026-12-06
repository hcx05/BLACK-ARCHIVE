<?php

namespace App\Twig;

use App\Content\RosterContent;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

/** Exposes the shell chrome (nav, strings, status rail) to every template. */
final class RosterExtension extends AbstractExtension implements GlobalsInterface
{
    public function __construct(private readonly RosterContent $content)
    {
    }

    public function getGlobals(): array
    {
        return [
            'str' => $this->content->str(),
            'nav' => $this->content->nav(),
            'services' => $this->content->services(),
            'tip' => $this->content->tipOfTheDay(),
        ];
    }
}
