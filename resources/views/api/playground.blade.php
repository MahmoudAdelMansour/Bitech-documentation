<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>API Playground</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto; margin:24px; background:#fafafa; color:#111}
        .card{background:#fff; border-radius:14px; padding:16px; box-shadow:0 2px 10px rgba(0,0,0,.06); margin-bottom:16px}
        label{display:block; font-weight:600; margin:6px 0}
        input[type="text"], input[type="number"], select, textarea{
            width:100%; padding:10px; border:1px solid #ddd; border-radius:10px; background:#fcfcfc
        }
        textarea{min-height:120px; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace}
        pre{background:#0f172a; color:#e2e8f0; padding:12px; border-radius:10px; overflow:auto}
        .grid{display:grid; gap:12px}
        @media (min-width:900px){ .grid-2{grid-template-columns:1fr 1fr} }
        .btn{padding:12px 16px; border:0; border-radius:12px; background:#111827; color:#fff; font-weight:700; cursor:pointer}
        .muted{color:#555}
        .error{background:#fee2e2; color:#991b1b; padding:10px; border-radius:10px}
        small{color:#666}
        .kvs{display:grid; grid-template-columns: 160px 1fr; gap:6px}
        code{background:#f1f5f9; padding:2px 6px; border-radius:6px}
    </style>
</head>
<body>

<h1>API Playground</h1>

@error('json')
<div class="card error">{{ $message }}</div>
@enderror

@if(!empty($error))
    <div class="card error">{{ $error }}</div>
@endif

<form class="card" method="POST" action="{{ route('api.playground.send') }}">
    @csrf
    <div class="grid grid-2">
        <div>
            <label>Method</label>
            <select name="method">
                @foreach (['GET','POST','PUT','PATCH','DELETE'] as $m)
                    <option value="{{ $m }}" {{ ($defaults['method'] ?? '') === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Timeout (sec)</label>
            <input type="number" min="1" max="120" name="timeout" value="{{ $defaults['timeout'] ?? 30 }}">
        </div>
    </div>

    <label>URL</label>
    <input type="text" name="url" value="{{ $defaults['url'] ?? '' }}" placeholder="https://api.example.com/resource">

    <div class="grid grid-2">
        <div>
            <label>Headers (JSON)</label>
            <textarea name="headers" placeholder='{"Authorization":"Bearer ...","Accept":"application/json"}'>{{ $defaults['headers'] ?? '{}' }}</textarea>
        </div>
        <div>
            <label>Query Params (JSON)</label>
            <textarea name="query" placeholder='{"page":1,"limit":10}'>{{ $defaults['query'] ?? '{}' }}</textarea>
        </div>
    </div>

    <label>Body (JSON) — للـ POST/PUT/PATCH</label>
    <textarea name="body" placeholder='{"name":"test"}'>{{ $defaults['body'] ?? '{}' }}</textarea>

    <button class="btn" type="submit">Send Request</button>
</form>

@if($requestInfo)
    <div class="card">
        <h2>Request</h2>
        <div class="kvs">
            <div>Method</div><div><code>{{ $requestInfo['method'] }}</code></div>
            <div>URL</div><div><code>{{ $requestInfo['url'] }}</code></div>
            <div>Timeout</div><div><code>{{ $requestInfo['timeout'] }}s</code></div>
        </div>

        <h3>Headers</h3>
        <pre>{{ json_encode($requestInfo['headers'], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}</pre>

        <h3>Query</h3>
        <pre>{{ json_encode($requestInfo['query'], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}</pre>

        @if(in_array($requestInfo['method'], ['POST','PUT','PATCH']))
            <h3>Body</h3>
            <pre>{{ json_encode($requestInfo['body'], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}</pre>
        @endif
    </div>
@endif

@if($responseInfo)
    <div class="card">
        <h2>Response</h2>
        <div class="kvs">
            <div>Status</div><div><code>{{ $responseInfo['status'] }}</code></div>
            <div>Time</div><div><code>{{ $responseInfo['duration_ms'] }} ms</code></div>
            <div>Size</div><div><code>{{ $responseInfo['size_bytes'] }} bytes</code></div>
            <div>Effective URL</div><div><code>{{ $responseInfo['effective_uri'] }}</code></div>
        </div>

        <h3>Headers</h3>
        <pre>{{ json_encode($responseInfo['headers'], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}</pre>

        <h3>Body</h3>
        @php
            $body = $responseInfo['body'];
        @endphp

        @if(is_array($body))
            <pre>{{ json_encode($body, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}</pre>
        @else
            <pre>{{ $body }}</pre>
        @endif
    </div>
@endif

</body>
</html>
