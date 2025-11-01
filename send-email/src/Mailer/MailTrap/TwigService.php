<?php

namespace App\Mailer\MailTrap;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

final class TwigService
{
    private $loader;
    private $twig;

    public function __construct(string $path)
    {
        $this->loader = new FilesystemLoader($path);
        $this->twig   = new Environment($this->loader);
    }

    public function render(string $template, array $data ): string 
    {
        return $this->twig->render($template, $data);
    
    }
}