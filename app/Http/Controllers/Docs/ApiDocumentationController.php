<?php

namespace App\Http\Controllers\Docs;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ApiDocumentationController extends Controller
{
    public function __invoke(): View
    {
        return view('docs.api', [
            'openapiPath' => 'docs/openapi/adzair-openapi.yaml',
            'postmanPath' => 'docs/postman/AdzAir.postman_collection.json',
        ]);
    }
}
