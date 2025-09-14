<?php

namespace App\Domains\API\Http\Controllers;

use App\Domains\Documentation\Models\Subscribe;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiPlaygroundController extends Controller
{
    public function index()
    {
        $baseUrl = rtrim(config('services.abin.base_url'), '/');

        return view('api.playground', [

            'defaults' => [
                'method'  => 'GET',
                'url'     => $baseUrl . '/posts/1',
                'headers' => json_encode([
                    'Authorization' => config('services.abin.token') ? ('Bearer ' . config('services.abin.token')) : '',
                    'Accept'        => 'application/json',
                ], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE),
                'query'   => json_encode(new \stdClass(), JSON_PRETTY_PRINT),
                'body'    => json_encode(new \stdClass(), JSON_PRETTY_PRINT),
                'timeout' => 30,
            ],
            'requestInfo' => null,
            'responseInfo'=> null,
            'error'       => null,
        ]);
    }

    public function send(Request $request)
    {
        $developer = auth('developer')->user();

        if (!$developer || !$developer->subscription) {
            return view('api.playground', [
                'defaults'    => [],
                'requestInfo' => null,
                'responseInfo'=> null,
                'error'       => 'You do not have an active subscription.',
            ]);
        }

        if ($developer->subscription->remaining <= 0) {
            return view('api.playground', [
                'defaults'    => [],
                'requestInfo' => null,
                'responseInfo'=> null,
                'error'       => 'Your subscription has expired. Please renew.',
            ]);
        }

        $validated = $request->validate([
            'method'  => 'required|in:GET,POST,PUT,PATCH,DELETE',
            'url'     => 'required|url',
            'headers' => 'nullable|string',
            'query'   => 'nullable|string',
            'body'    => 'nullable|string',
            'timeout' => 'nullable|integer|min:1|max:120',
        ]);

        try {
            $headers = $this->parseJsonField($validated['headers'] ?? '{}');
            $query   = $this->parseJsonField($validated['query'] ?? '{}');
            $body    = $this->parseJsonField($validated['body'] ?? '{}');
        } catch (\JsonException $e) {
            return back()
                ->withErrors(['json' => 'Invalid JSON format: ' . $e->getMessage()])
                ->withInput();
        }

        try {
            $http = Http::acceptJson()
                ->timeout($validated['timeout'] ?? 30)
                ->retry(1, 200);

            if (!empty($headers) && is_array($headers)) {
                $cleanHeaders = array_filter($headers, fn($value) => !empty(trim($value)));
                if (!empty($cleanHeaders)) {
                    $http = $http->withHeaders($cleanHeaders);
                }
            }

            $start = microtime(true);

            if (in_array($validated['method'], ['POST', 'PUT', 'PATCH'])) {
                $response = !empty($query) && is_array($query)
                    ? $http->{strtolower($validated['method'])}($validated['url'], $body, $query)
                    : $http->{strtolower($validated['method'])}($validated['url'], $body);
            } else {
                $response = !empty($query) && is_array($query)
                    ? $http->{strtolower($validated['method'])}($validated['url'], $query)
                    : $http->{strtolower($validated['method'])}($validated['url']);
            }

            $durationMs = (int) ((microtime(true) - $start) * 1000);

            $requestInfo = [
                'method'  => $validated['method'],
                'url'     => $validated['url'],
                'headers' => $headers,
                'query'   => $query,
                'body'    => $body,
                'timeout' => $validated['timeout'] ?? 30,
            ];

            $rawBody = $response->body();
            $decoded = null;

            if (!empty($rawBody)) {
                try {
                    $decoded = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    $decoded = null;
                }
            }

            $responseInfo = [
                'status'        => $response->status(),
                'headers'       => $response->headers(),
                'duration_ms'   => $durationMs,
                'size_bytes'    => strlen($rawBody),
                'effective_uri' => $validated['url'],
                'body'          => $decoded ?? $rawBody,
                'raw_body'      => $rawBody,
            ];

            // 👇 هنا بننقص عدد الـ remaining
            $developer->subscription->decrement('remaining');

            return view('developer.dashboard', [
                'defaults'    => [
                    'method'  => $validated['method'],
                    'url'     => $validated['url'],
                    'headers' => json_encode($headers, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE),
                    'query'   => json_encode($query,   JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE),
                    'body'    => json_encode($body,    JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE),
                    'timeout' => $validated['timeout'] ?? 30,
                ],
                'requestInfo' => $requestInfo,
                'responseInfo'=> $responseInfo,
                'error'       => null,
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return view('api.playground', [
                'defaults'    => $this->keepOld($validated, $headers ?? [], $query ?? [], $body ?? []),
                'requestInfo' => null,
                'responseInfo'=> null,
                'error'       => 'Connection issue: ' . $e->getMessage(),
            ]);
        } catch (\Illuminate\Http\Client\RequestException $e) {
            return view('api.playground', [
                'defaults'    => $this->keepOld($validated, $headers ?? [], $query ?? [], $body ?? []),
                'requestInfo' => null,
                'responseInfo'=> null,
                'error'       => 'Request error: ' . $e->getMessage() . ' (Status: ' . $e->response?->status() . ')',
            ]);
        } catch (\Throwable $e) {
            return view('api.playground', [
                'defaults'    => $this->keepOld($validated, $headers ?? [], $query ?? [], $body ?? []),
                'requestInfo' => null,
                'responseInfo'=> null,
                'error'       => 'Unexpected error occurred: ' . $e->getMessage(),
            ]);
        }
    }



    private function parseJsonField($jsonString)
    {
        if (empty(trim($jsonString))) {
            return [];
        }

        $decoded = json_decode($jsonString, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($decoded)) {
            return [];
        }

        return $decoded;
    }

    private function keepOld($validated, $headers, $query, $body)
    {
        return [
            'method'  => $validated['method'] ?? 'GET',
            'url'     => $validated['url'] ?? '',
            'headers' => json_encode($headers, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE),
            'query'   => json_encode($query,   JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE),
            'body'    => json_encode($body,    JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE),
            'timeout' => $validated['timeout'] ?? 30,
        ];
    }
}
