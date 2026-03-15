<?php

declare(strict_types=1);

namespace App\Core;

class Application
{
    private Router $router;
    private Request $request;

    public function __construct()
    {
        $this->router = new Router();
        $this->request = new Request();
    }

    public function router(): Router
    {
        return $this->router;
    }

    public function run(): void
    {
        $this->router->dispatch($this->request);
    }
}
