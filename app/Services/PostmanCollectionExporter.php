<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

class PostmanCollectionExporter
{
    /**
     * Build a Postman Collection v2.1.0 array from the latest OpenAPI 3.x spec.
     *
     * @return array<string, mixed>
     */
    public function export(?string $baseUrl = null): array
    {
        $spec = $this->loadOpenApiSpec();
        $info = $spec['info'] ?? [];
        $resolvedBaseUrl = rtrim($baseUrl ?: config('app.url', 'http://localhost'), '/');

        $folders = [];
        $ungrouped = [];

        foreach ($spec['paths'] ?? [] as $path => $operations) {
            if (! is_array($operations)) {
                continue;
            }

            foreach ($operations as $method => $operation) {
                if (! is_array($operation) || ! in_array(strtolower((string) $method), ['get', 'post', 'put', 'patch', 'delete', 'options', 'head'], true)) {
                    continue;
                }

                $item = $this->buildPostmanItem((string) $path, strtoupper((string) $method), $operation);
                $tag = $operation['tags'][0] ?? null;

                if (is_string($tag) && $tag !== '') {
                    $folders[$tag][] = $item;
                } else {
                    $ungrouped[] = $item;
                }
            }
        }

        $items = [];
        foreach ($folders as $folderName => $folderItems) {
            $items[] = [
                'name' => $folderName,
                'item' => $folderItems,
            ];
        }

        foreach ($ungrouped as $item) {
            $items[] = $item;
        }

        return [
            'info' => [
                '_postman_id' => (string) Str::uuid(),
                'name' => ($info['title'] ?? config('app.name', 'Jalizan Hub')) . ' (v' . ($info['version'] ?? '2.0.0') . ')',
                'description' => $info['description'] ?? '',
                'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
            ],
            'variable' => [
                [
                    'key' => 'base_url',
                    'value' => $resolvedBaseUrl,
                    'type' => 'string',
                ],
            ],
            'item' => $items,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function loadOpenApiSpec(): array
    {
        $docsDir = config('l5-swagger.defaults.paths.docs', storage_path('api-docs'));
        $docsFile = config('l5-swagger.documentations.default.paths.docs_json', 'api-docs.json');
        $specPath = rtrim((string) $docsDir, '/') . '/' . ltrim((string) $docsFile, '/');

        if (! File::exists($specPath)) {
            Artisan::call('l5-swagger:generate');
        }

        if (! File::exists($specPath)) {
            throw new RuntimeException('OpenAPI documentation file could not be generated.');
        }

        $decoded = json_decode((string) File::get($specPath), true);
        if (! is_array($decoded)) {
            throw new RuntimeException('Invalid OpenAPI documentation JSON.');
        }

        return $decoded;
    }

    /**
     * @param  array<string, mixed>  $operation
     * @return array<string, mixed>
     */
    private function buildPostmanItem(string $path, string $method, array $operation): array
    {
        $postmanPath = preg_replace('/\{([^}]+)\}/', ':$1', ltrim($path, '/')) ?? ltrim($path, '/');
        $segments = $postmanPath === '' ? [] : explode('/', $postmanPath);

        $queryParams = [];
        $pathVariables = [];
        $headers = [
            [
                'key' => 'Accept',
                'value' => 'application/json',
            ],
        ];

        foreach ($operation['parameters'] ?? [] as $param) {
            if (! is_array($param)) {
                continue;
            }

            $in = $param['in'] ?? '';
            $name = (string) ($param['name'] ?? '');
            $example = (string) ($param['schema']['example'] ?? $param['example'] ?? '');

            if ($in === 'query' && $name !== '') {
                $queryParams[] = [
                    'key' => $name,
                    'value' => $example,
                    'disabled' => ! (bool) ($param['required'] ?? false),
                ];
            } elseif ($in === 'path' && $name !== '') {
                $pathVariables[] = [
                    'key' => $name,
                    'value' => $example,
                ];
            } elseif ($in === 'header' && $name !== '') {
                $headers[] = [
                    'key' => $name,
                    'value' => $example,
                ];
            }
        }

        $url = [
            'raw' => '{{base_url}}/' . ltrim($postmanPath, '/'),
            'host' => ['{{base_url}}'],
            'path' => $segments,
        ];

        if ($queryParams !== []) {
            $url['query'] = $queryParams;
        }

        if ($pathVariables !== []) {
            $url['variable'] = $pathVariables;
        }

        $request = [
            'method' => $method,
            'header' => $headers,
            'url' => $url,
            'description' => $operation['description'] ?? ($operation['summary'] ?? ''),
        ];

        $jsonSchema = $operation['requestBody']['content']['application/json']['schema'] ?? null;
        if (is_array($jsonSchema)) {
            $request['header'][] = [
                'key' => 'Content-Type',
                'value' => 'application/json',
            ];
            $request['body'] = [
                'mode' => 'raw',
                'raw' => json_encode($this->exampleFromSchema($jsonSchema), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}',
                'options' => [
                    'raw' => [
                        'language' => 'json',
                    ],
                ],
            ];
        }

        return [
            'name' => $operation['summary'] ?? ($method . ' ' . $path),
            'request' => $request,
            'response' => [],
        ];
    }

    /**
     * @param  array<string, mixed>  $schema
     * @return mixed
     */
    private function exampleFromSchema(array $schema): mixed
    {
        if (array_key_exists('example', $schema)) {
            return $schema['example'];
        }

        if (($schema['type'] ?? null) === 'object' || isset($schema['properties'])) {
            $result = [];
            foreach ($schema['properties'] ?? [] as $prop => $propSchema) {
                $result[$prop] = is_array($propSchema) ? $this->exampleFromSchema($propSchema) : '';
            }

            return $result;
        }

        if (($schema['type'] ?? null) === 'array') {
            $items = $schema['items'] ?? [];

            return is_array($items) ? [$this->exampleFromSchema($items)] : [];
        }

        return match ($schema['type'] ?? 'string') {
            'integer', 'number' => 0,
            'boolean' => false,
            default => '',
        };
    }
}
