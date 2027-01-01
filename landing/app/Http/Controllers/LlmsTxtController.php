<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class LlmsTxtController extends Controller
{
    public function __invoke(): Response
    {
        $path = resource_path('llms.txt');
        abort_unless(is_file($path), 404);

        return response((string) file_get_contents($path), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=86400')
            ->setCharset('UTF-8');
    }
}
