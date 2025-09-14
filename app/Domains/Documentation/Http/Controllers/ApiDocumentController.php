<?php

namespace App\Domains\Documentation\Http\Controllers;

use App\Domains\Documentation\Models\Document;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiDocumentController extends Controller
{
    public function index()
    {
        $documents = Document::all();

        return view('document', [
            'documents' => $documents,
            'requestInfo' => null,
            'responseInfo' => null,
            'error' => null,
        ]);
    }

    public function sendRequest(Request $request)
    {
        $developer = auth('developer')->user();

        if (!$developer || !$developer->subscription) {
            return redirect()->back()->with('error', 'You do not have an active subscription.');
        }

        if ($developer->subscription->remaining <= 0) {
            return redirect()->back()->with('error', 'Your subscription has expired. Please renew.');
        }

        $validated = $request->validate([
            'method'  => 'required|in:GET,POST,PUT,PATCH,DELETE',
            'url'     => 'required|url',
            'headers' => 'nullable|string',
            'query'   => 'nullable|string',
            'body'    => 'nullable|string',
            'timeout' => 'nullable|integer|min:1|max:120',
            'api_id'  => 'required|integer',
        ]);

        try {
            $headers = $this->parseJsonField($validated['headers'] ?? '{}');
            $query   = $this->parseJsonField($validated['query'] ?? '{}');
            $body    = $this->parseJsonField($validated['body'] ?? '{}');
        } catch (\JsonException $e) {
            return redirect()->back()->with('error', 'خطأ في تنسيق JSON: ' . $e->getMessage());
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

            if ($response->successful()) {
                $developer->subscription->decrement('remaining');
            }

            return redirect()->back()->with([
                'requestInfo'  => $requestInfo,
                'responseInfo' => $responseInfo,
                'error'        => null,
                'api_id'       => $validated['api_id'],
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return redirect()->back()->with('error', 'مشكلة اتصال: ' . $e->getMessage());
        } catch (\Illuminate\Http\Client\RequestException $e) {
            return redirect()->back()->with('error', 'خطأ في الـ Request: ' . $e->getMessage() . ' (Status: ' . ($e->response?->status() ?? 'N/A') . ')');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'حصل خطأ غير متوقع: ' . $e->getMessage());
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
}
