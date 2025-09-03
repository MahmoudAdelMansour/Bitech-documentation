@extends('document')

@section('content')
    <div class="container my-4">
        <div id="agency" class="d-flex justify-content-between align-items-center mb-4">
            <div class="api-header-info" >
                <h2 class="api-title">test</h2>
                <p class="api-description">test description</p>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="api-header-info" id="introduction">
                <h2 class="api-title">test</h2>
                <p class="api-description">test description</p>
            </div>
        </div>
        <div class="row my-4">
            <!-- Description Section -->
            <div class="col-md-6">
                <h2 class="fw-bold">Errors</h2>
                <p>
                    The system uses standard HTTP response codes to indicate the success or failure of an API request.
                    <br>
                    In general:
                </p>
                <ul>
                    <li><strong>2xx</strong> → Indicates success.</li>
                    <li><strong>4xx</strong> → Indicates an error that failed given the information provided (e.g., a required parameter was missing, invalid token, etc.).</li>
                    <li><strong>5xx</strong> → Indicates an internal server error (rare).</li>
                </ul>
                <p>
                    Some <code>4xx</code> errors can be handled programmatically (for example, a declined card).
                    An error code will briefly explain what went wrong.
                </p>
            </div>

            <div class="col-md-6" id="error">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">
                        HTTP STATUS CODE SUMMARY
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <tbody>
                            <tr class="table-success">
                                <td><code>200</code></td>
                                <td>OK</td>
                                <td>Everything worked as expected.</td>
                            </tr>
                            <tr class="table-warning">
                                <td><code>400</code></td>
                                <td>Bad Request</td>
                                <td>The request was unacceptable, often due to a missing parameter.</td>
                            </tr>
                            <tr class="table-warning">
                                <td><code>401</code></td>
                                <td>Unauthorized</td>
                                <td>No valid API key provided.</td>
                            </tr>
                            <tr class="table-warning">
                                <td><code>402</code></td>
                                <td>Request Failed</td>
                                <td>The parameters were valid but the request failed.</td>
                            </tr>
                            <tr class="table-warning">
                                <td><code>403</code></td>
                                <td>Forbidden</td>
                                <td>The API key doesn’t have permissions to perform the request.</td>
                            </tr>
                            <tr class="table-warning">
                                <td><code>404</code></td>
                                <td>Not Found</td>
                                <td>The requested resource doesn’t exist.</td>
                            </tr>
                            <tr class="table-warning">
                                <td><code>409</code></td>
                                <td>Conflict</td>
                                <td>The request conflicts with another request (for example, duplicate data).</td>
                            </tr>
                            <tr class="table-warning">
                                <td><code>424</code></td>
                                <td>External Dependency Failed</td>
                                <td>The request couldn’t be completed due to a failure in a dependency external to the system.</td>
                            </tr>
                            <tr class="table-warning">
                                <td><code>429</code></td>
                                <td>Too Many Requests</td>
                                <td>Too many requests sent too quickly. Please slow down (rate limit).</td>
                            </tr>
                            <tr class="table-danger">
                                <td><code>500</code></td>
                                <td>Internal Server Error</td>
                                <td>An unexpected error occurred on the server side.</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>API Reference & Testing</h1>
        </div>

        @error('json')
        <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        @if(!empty($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif

        @forelse($documents as $doc)
            <div class="api-section mb-5" id="{{ $doc->title }}">
                <!-- API Reference Section -->
                <div class="reference-section mb-4">
                    <div class="row">
                        <!-- Left Side - API Info -->
                        <div class="col-md-6 api-info-section">
                            <div class="api-header-info">
                                <h2 class="api-title">{{ $doc->title }}</h2>
                                <p class="api-description">{{ $doc->description }}</p>
                            </div>
                        </div>

                        <!-- Right Side - Code Boxes -->
                        <div class="col-md-6 code-boxes-section">
                            <!-- Response Box -->
                            <div class="code-box mb-3">
                                <div class="code-box-header">
                                    <h6 class="code-title">
                                        <i class="fas fa-arrow-left text-success"></i> Response Example
                                    </h6>
                                    <button class="copy-btn" onclick="copyToClipboard('response-ref-{{ $doc->id }}', this)">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                <div class="code-box-content">
                                    <pre id="response-ref-{{ $doc->id }}">{{ $doc->example_resource ?? 'No response data available' }}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- API Testing Section -->
                <div class="testing-section">
                    <div class="testing-header mb-3">
                        <h3 class="test-title">
                            <i class="fas fa-flask text-warning"></i> Test this API
                        </h3>
                        <p class="test-description">Modify the parameters below and test the API endpoint</p>
                    </div>

                    <form class="test-form" method="POST" action="{{ route('api.docs.test') }}#results-{{ $doc->id }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Method</label>
                                <select name="method" class="form-select">
                                    @foreach (['GET','POST','PUT','PATCH','DELETE'] as $m)
                                        <option value="{{ $m }}" {{ ($doc->type ?? 'GET') === $m ? 'selected' : '' }}>{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Timeout (sec)</label>
                                <input type="number" min="1" max="120" name="timeout" value="30" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">&nbsp;</label>
                                <button class="btn btn-primary w-100" type="submit">
                                    <i class="fas fa-paper-plane"></i> Send Request
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">URL</label>
                            <input type="text" name="url" value="{{ $doc->base_url ?? '' }}" class="form-control" placeholder="https://api.example.com/resource">
                        </div>

                        <div class="row">
                            <div class=" mb-3">
                                <label class="form-label">Headers (JSON)</label>
                                <textarea name="headers" class="form-control code-textarea" rows="6" placeholder='{"Authorization":"Bearer ...","Accept":"application/json"}'>{{ $doc->header ?? '{}' }}</textarea>
                            </div>
                        </div>

                        @if(in_array($doc->type ?? 'GET', ['POST','PUT','PATCH']))
                            <div class="mb-3">
                                <label class="form-label">Body (JSON) — للـ {{ $doc->type ?? 'POST' }}</label>
                                <textarea name="body" class="form-control code-textarea" rows="8" placeholder='{"name":"test"}'>{{ $doc->example_request ?? '{}' }}</textarea>
                            </div>
                        @endif

                        <input type="hidden" name="api_id" value="{{ $doc->id }}">
                    </form>
                </div>

                <!-- Test Results Section -->
                @if(request('api_id') == $doc->id && ($requestInfo || $responseInfo))
                    <div class="results-section mt-4" id="results-{{ $doc->id }}">
                        <div class="results-header mb-3">
                            <h3 class="results-title">
                                <i class="fas fa-chart-line text-success"></i> Test Results
                            </h3>
                        </div>
                        @if($responseInfo)
                            <div class="result-box">
                                <div class="result-header d-flex justify-content-between align-items-center">
                                    <h4 class="result-title">
                                        <i class="fas fa-arrow-down text-success"></i> Response Received
                                    </h4>
                                    <button class="btn btn-sm btn-outline-secondary toggle-response" data-target="response-{{ $doc->id }}">
                                        Hide
                                    </button>
                                </div>
                                <div class="result-content" id="response-{{ $doc->id }}">
                                    <div class="result-meta mb-3">
                                        <span class="meta-item status-{{ $responseInfo['status'] < 400 ? 'success' : 'error' }}">
                                            <strong>Status:</strong> <code>{{ $responseInfo['status'] }}</code>
                                        </span>
                                    </div>

                                    <h5>Response Body</h5>
                                    @php
                                        $body = $responseInfo['body'];
                                    @endphp

                                    @if(is_array($body))
                                        <pre class="result-code">{{ json_encode($body, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}</pre>
                                    @else
                                        <pre class="result-code">{{ $body }}</pre>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <hr class="section-divider">
                @empty
                    <div class="empty-state text-center">
                        <h3>No API Documents Found</h3>
                    </div>
        @endforelse
    </div>

    <style>
        /* Main Layout */
        .api-section {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
        }

        .section-divider {
            margin: 30px 0 0 0;
            border: none;
            height: 1px;
            background: linear-gradient(to right, transparent, #e2e8f0, transparent);
        }

        /* Reference Section */
        .reference-section {
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 30px;
        }

        .api-info-section {
            padding-right: 30px;
        }

        .api-title {
            font-size: 28px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .api-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .method-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 2px solid;
        }

        .method-get { background: #dcfce7; color: #15803d; border-color: #15803d; }
        .method-post { background: #dbeafe; color: #1d4ed8; border-color: #1d4ed8; }
        .method-put { background: #fef3c7; color: #d97706; border-color: #d97706; }
        .method-delete { background: #fee2e2; color: #dc2626; border-color: #dc2626; }

        .endpoint-url {
            font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
            font-size: 13px;
            color: #64748b;
            background: #f1f5f9;
            padding: 4px 8px;
            border-radius: 4px;
        }

        .api-description {
            font-size: 16px;
            line-height: 1.6;
            color: #4b5563;
            margin: 20px 0;
        }

        .code-boxes-section {
            padding-left: 30px;
        }

        .code-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .code-box-header {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #cbd5e1;
        }

        .code-title {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .code-box-content {
            background: #ffffff;
            max-height: 250px;
            overflow-y: auto;
        }

        .code-box-content pre {
            margin: 0;
            padding: 16px;
            background: transparent;
            border: none;
            font-family: 'SF Mono', 'Monaco', 'Consolas', 'Roboto Mono', monospace;
            font-size: 13px;
            line-height: 1.5;
            color: #1a202c;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        /* Testing Section */
        .testing-section {
            padding-top: 30px;
        }

        .testing-header {
            border-bottom: 2px solid #f59e0b;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .test-title {
            font-size: 22px;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .test-description {
            color: #6b7280;
            margin: 0;
            font-size: 14px;
        }

        .test-form {
            background: #fefbf3;
            border: 1px solid #fcd34d;
            border-radius: 10px;
            padding: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
            display: block;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #ffffff;
            font-size: 14px;
            line-height: 1.5;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .code-textarea {
            font-family: 'SF Mono', 'Monaco', 'Consolas', 'Roboto Mono', monospace;
            font-size: 13px;
            line-height: 1.4;
        }

        /* Results Section */
        .results-section {
            padding-top: 30px;
            border-top: 2px solid #f1f5f9;
        }

        .results-header {
            border-bottom: 2px solid #10b981;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .results-title {
            font-size: 22px;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .result-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            overflow: hidden;
        }

        .result-header {
            background: linear-gradient(135deg, #bbf7d0 0%, #86efac 100%);
            padding: 15px 20px;
            border-bottom: 1px solid #86efac;
        }

        .result-title {
            font-size: 18px;
            font-weight: 600;
            color: #065f46;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .result-content {
            padding: 20px;
        }

        .result-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            padding: 15px;
            background: #ffffff;
            border-radius: 6px;
            border: 1px solid #d1fae5;
        }

        .meta-item {
            font-size: 14px;
            color: #374151;
        }

        .meta-item code {
            background: #f3f4f6;
            color: #1f2937;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 13px;
        }

        .status-success code {
            background: #dcfce7;
            color: #15803d;
        }

        .status-error code {
            background: #fee2e2;
            color: #dc2626;
        }

        .result-content h5 {
            font-size: 16px;
            font-weight: 600;
            color: #065f46;
            margin: 20px 0 10px 0;
        }

        .result-code {
            background: #ffffff;
            border: 1px solid #d1fae5;
            color: #0f172a;
            padding: 16px;
            border-radius: 6px;
            font-family: 'SF Mono', 'Monaco', 'Consolas', 'Roboto Mono', monospace;
            font-size: 13px;
            line-height: 1.4;
            white-space: pre-wrap;
            word-wrap: break-word;
            max-height: 400px;
            overflow-y: auto;
        }

        /* Copy Button */
        .copy-btn {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 11px;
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

        .copy-btn.copied {
            background: #10b981;
        }

        .copy-btn.error {
            background: #ef4444;
        }

        /* Buttons */
        .btn {
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            border: 1px solid;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            line-height: 1;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-decoration: none;
        }

        .btn-primary {
            background: #3b82f6;
            border-color: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            border-color: #2563eb;
            color: white;
        }

        .btn-lg {
            padding: 12px 24px;
            font-size: 16px;
        }

        /* Empty State */
        .empty-state {
            background: #f8fafc;
            border-radius: 12px;
            border: 2px dashed #e2e8f0;
            margin: 40px 0;
            padding: 60px 20px;
        }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Scrollbar Styling */
        .code-box-content::-webkit-scrollbar,
        .result-code::-webkit-scrollbar {
            width: 6px;
        }

        .code-box-content::-webkit-scrollbar-track,
        .result-code::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .code-box-content::-webkit-scrollbar-thumb,
        .result-code::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .code-box-content::-webkit-scrollbar-thumb:hover,
        .result-code::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .api-section {
                padding: 20px 15px;
            }

            .api-info-section,
            .code-boxes-section {
                padding-left: 0;
                padding-right: 0;
            }

            .code-boxes-section {
                margin-top: 30px;
            }

            .api-title {
                font-size: 24px;
            }

            .code-box-content {
                max-height: 200px;
            }

            .result-meta {
                flex-direction: column;
                gap: 10px;
            }

            .test-form {
                padding: 20px 15px;
            }
        }

        @media (max-width: 576px) {
            .api-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>

    <script>
        function copyToClipboard(elementId, button) {
            const element = document.getElementById(elementId);
            const text = element.textContent.trim();

            if (!navigator.clipboard) {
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
                    showCopySuccess(button);
                } catch (err) {
                    showCopyError(button);
                }

                document.body.removeChild(textArea);
                return;
            }

            navigator.clipboard.writeText(text).then(function() {
                showCopySuccess(button);
            }).catch(function(err) {
                console.error('Failed to copy: ', err);
                showCopyError(button);
            });
        }

        function showCopySuccess(button) {
            const originalHTML = button.innerHTML;
            const originalClasses = button.className;

            button.innerHTML = '<i class="fas fa-check"></i>';
            button.className = button.className.replace('copy-btn', 'copy-btn copied');

            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.className = originalClasses;
            }, 2000);
        }

        function showCopyError(button) {
            const originalHTML = button.innerHTML;
            const originalClasses = button.className;

            button.innerHTML = '<i class="fas fa-times"></i>';
            button.className = button.className.replace('copy-btn', 'copy-btn error');

            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.className = originalClasses;
            }, 2000);
        }

        // Add Font Awesome if not already included
        if (!document.querySelector('link[href*="font-awesome"]') && !document.querySelector('link[href*="fontawesome"]')) {
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css';
            document.head.appendChild(link);
        }

        // document.addEventListener("DOMContentLoaded", function () {
        //     const resultsSection = document.querySelector('[id^="results-"]');
        //     if (resultsSection) {
        //         resultsSection.scrollIntoView({ behavior: "smooth", block: "start" });
        //     }
        // });

        // buttom hidn
        document.querySelectorAll('.toggle-response').forEach(btn => {
            btn.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const content = document.getElementById(targetId);
                if (content.style.display === "none") {
                    content.style.display = "block";
                    this.textContent = "Hide";
                } else {
                    content.style.display = "none";
                    this.textContent = "Show";
                }
            });
        });
    </script>
@endsection
