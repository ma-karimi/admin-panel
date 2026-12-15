<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PostmanCollectionExporter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApiDocumentationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:api-docs.download-postman')->only('downloadPostman');
    }

    public function downloadPostman(Request $request, PostmanCollectionExporter $exporter): StreamedResponse
    {
        $collection = $exporter->export($request->getSchemeAndHttpHost());
        $json = json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}';

        return response()->streamDownload(
            static function () use ($json): void {
                echo $json;
            },
            'jalizan-hub-api.postman_collection.json',
            [
                'Content-Type' => 'application/json; charset=utf-8',
            ]
        );
    }
}
