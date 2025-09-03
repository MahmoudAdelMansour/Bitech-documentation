@extends('app')
@section('title', 'Api Reference')
@section('content')
    <div class="container">
        <!-- Header -->
        <div class="documentation-header">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1>{{ $document->title }}</h1>
                    <div class="d-flex align-items-center gap-3 mt-2">
                        <span class="badge bg-{{ $document->type === 'GET' ? 'success' : ($document->type === 'POST' ? 'primary' : ($document->type === 'PUT' ? 'warning' : 'danger')) }} fs-6">
                            {{ $document->type }}
                        </span>
                        @if($document->base_url)
                            <small class="text-muted">
                                <i class="fas fa-link"></i> {{ $document->base_url }}
                            </small>
                        @endif
                    </div>
                </div>
                <div class="btn-group">
                    <a href="{{ route('documents.edit', $document->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('documents.destroy', $document->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this document?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
            <p class="description">{{ $document->description }}</p>
        </div>

        <!-- Headers Section (if exists) -->
        @if($document->header)
            <div class="api-section">
                <h3 class="section-title">
                    <i class="fas fa-list text-info"></i> Headers
                </h3>
                <div class="code-container">
                    <div class="code-header">
                        <span class="language-label">JSON</span>
                        <button class="copy-btn" onclick="copyToClipboard('headers-code', this)">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                    <pre id="headers-code"><code class="language-json">{{ $document->formatted_header ?? $document->clean_header ?? (is_string($document->header) ? json_encode(json_decode(stripcslashes($document->header), true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : json_encode($document->header, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) }}</code></pre>
                </div>
            </div>
        @endif

        <!-- Request Section -->
        <div class="api-section">
            <h3 class="section-title">
                <i class="fas fa-arrow-right text-primary"></i> Request
            </h3>
            <div class="code-container">
                <div class="code-header">
                    <span class="language-label">PHP</span>
                    <button class="copy-btn" onclick="copyToClipboard('request-code', this)">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <pre id="request-code"><code class="language-php">{{ $document->formatted_request ?? $document->clean_request ?? stripcslashes(is_string($document->example_request) ? json_decode($document->example_request, true) ?? $document->example_request : implode("\n", (array)$document->example_request)) }}</code></pre>
            </div>
        </div>

        <!-- Response Section -->
        <div class="api-section">
            <h3 class="section-title">
                <i class="fas fa-arrow-left text-success"></i> Response
            </h3>
            <div class="code-container">
                <div class="code-header">
                    <span class="language-label">JSON</span>
                    <button class="copy-btn" onclick="copyToClipboard('response-code', this)">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <pre id="response-code"><code class="language-json">{{ $document->formatted_resource ?? $document->clean_resource ?? (is_string($document->example_resource) ? json_encode(json_decode(stripcslashes($document->example_resource), true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : json_encode($document->example_resource, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) }}</code></pre>
            </div>
        </div>
    </div>

    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .documentation-header {
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e1e8ed;
        }

        .documentation-header h1 {
            color: #1a1a1a;
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .description {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.6;
            margin: 0;
        }

        .api-section {
            margin-bottom: 32px;
        }

        .section-title {
            color: #1a1a1a;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .code-container {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .code-header {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #cbd5e1;
        }

        .language-label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .copy-btn {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .copy-btn:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }

        .copy-btn.success {
            background: #10b981;
        }

        .copy-btn.error {
            background: #ef4444;
        }

        .code-container pre {
            margin: 0;
            padding: 20px;
            background: transparent;
            border: none;
            overflow-x: auto;
            font-family: 'SF Mono', 'Monaco', 'Consolas', 'Roboto Mono', monospace;
            font-size: 14px;
            line-height: 1.6;
            color: #1a1a1a;
        }

        .code-container code {
            background: transparent;
            padding: 0;
            border: none;
            color: inherit;
        }

        .actions {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e1e8ed;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .badge {
            font-size: 0.8em;
            padding: 0.5em 0.8em;
            border-radius: 20px;
        }

        .document-info {
            border: 1px solid #e1e8ed;
        }
    </style>

    <script>
        function copyToClipboard(elementId, button) {
            const element = document.getElementById(elementId);
            const text = element.textContent;

            // Check if clipboard API is supported
            if (!navigator.clipboard) {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = text;
                textArea.style.position = 'fixed';
                textArea.style.left = '-999999px';
                textArea.style.top = '-999999px';
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();

                try {
                    document.execCommand('copy');
                    showCopyFeedback(button, true);
                } catch (err) {
                    showCopyFeedback(button, false);
                }

                document.body.removeChild(textArea);
                return;
            }

            // Modern clipboard API
            navigator.clipboard.writeText(text).then(function() {
                showCopyFeedback(button, true);
            }).catch(function(err) {
                console.error('Failed to copy: ', err);
                showCopyFeedback(button, false);
            });
        }

        function showCopyFeedback(button, success) {
            const originalText = button.innerHTML;
            const originalClass = button.className;

            if (success) {
                button.innerHTML = '<i class="fas fa-check"></i> Copied!';
                button.className = button.className.replace('btn-primary', '') + ' success';
            } else {
                button.innerHTML = '<i class="fas fa-times"></i> Failed!';
                button.className = button.className.replace('btn-primary', '') + ' error';
            }

            // Reset after 2 seconds
            setTimeout(() => {
                button.innerHTML = originalText;
                button.className = originalClass;
            }, 2000);
        }
    </script>
@endsection
