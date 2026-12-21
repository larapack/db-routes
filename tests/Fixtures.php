<?php

namespace Larapack\DbRoutes\Tests;

use Closure;
use Illuminate\Http\Request;

class PageController
{
    public function show($slug = 'home')
    {
        return "page:{$slug}";
    }

    public function store()
    {
        return 'stored';
    }
}

class InvokableController
{
    public function __invoke()
    {
        return 'invoked';
    }
}

class AddHeader
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        $response->headers->set('X-Db-Routes', 'yes');

        return $response;
    }
}
