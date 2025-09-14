@extends('document')

@section('content')
    <div class="container my-4">
        <!-- Agency Section -->
        <div id="agency" class="card mb-4 shadow-sm">
            <div class="card-body">
                <h2 class="card-title fw-bold">Agency</h2>
                <p class="card-text">
                    This section describes the agency details and its role in the system.
                </p>
            </div>
        </div>

        <!-- Introduction Section -->
        <div id="introduction" class="card mb-4 shadow-sm">
            <div class="card-body">
                <h2 class="card-title fw-bold">Introduction</h2>
                <p class="card-text">
                    Welcome to the API documentation. Here you’ll find all the information you need
                    to interact with our system’s endpoints.
                </p>
            </div>
        </div>

        <!-- Errors Section -->
        <div id="error" class="card mb-4 shadow-sm">
            <div class="card-body">
                <div class="row">
                    <!-- Left Column: Title & Description -->
                    <div class="col-md-6">
                        <h2 class="card-title fw-bold">Errors</h2>
                        <p class="card-text">
                            Errors in this API follow the standard HTTP status code conventions.
                            Every request you make to the API will return a status code that indicates whether
                            the request was successful, failed because of client-side issues, or failed due to
                            server-side problems.
                        </p>
                        <p class="card-text">
                            <strong>Detailed Explanation:</strong><br>
                            - <strong>2xx (Success):</strong> These codes mean the request was successfully processed.
                            - <strong>4xx (Client Errors):</strong> The request was invalid (e.g., missing parameters, invalid authentication).
                            - <strong>5xx (Server Errors):</strong> The API failed to handle the request (retry later).
                        </p>
                        <p class="card-text text-muted">
                            💡 <em>Tip: Always handle errors gracefully in your application, show user-friendly
                                messages, and log technical details for developers.</em>
                        </p>
                    </div>

                    <!-- Right Column: Table -->
                    <div class="col-md-6">
                        <div class="card shadow-sm h-100">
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
                                        <td>The request was unacceptable, often due to missing parameters.</td>
                                    </tr>
                                    <tr class="table-warning">
                                        <td><code>401</code></td>
                                        <td>Unauthorized</td>
                                        <td>No valid API key provided.</td>
                                    </tr>
                                    <tr class="table-warning">
                                        <td><code>403</code></td>
                                        <td>Forbidden</td>
                                        <td>No permission to perform request.</td>
                                    </tr>
                                    <tr class="table-warning">
                                        <td><code>404</code></td>
                                        <td>Not Found</td>
                                        <td>Requested resource not found.</td>
                                    </tr>
                                    <tr class="table-danger">
                                        <td><code>500</code></td>
                                        <td>Internal Server Error</td>
                                        <td>Unexpected error occurred.</td>
                                    </tr>
                                    <tr class="table-danger">
                                        <td><code>503</code></td>
                                        <td>Service Unavailable</td>
                                        <td>The server is not ready to handle the request.</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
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
                <div class="reference-section mb-4">
                    <div class="row">
                        <div class="col-md-6 api-info-section">
                            <div class="api-header-info">
                                <h2 class="api-title">{{ $doc->title }}</h2>
                                <p class="api-description">{{ $doc->description }}</p>
                            </div>
                        </div>

                        <div class="col-md-6 code-boxes-section">
                            <div class="code-box mb-3">
                                <div class="code-box-header d-flex justify-content-between">
                                    <h6 class="code-title">
                                        <i class="fas fa-arrow-left text-success"></i> Response Example
                                    </h6>
                                    <button class="copy-btn btn btn-sm btn-outline-secondary"
                                            onclick="copyToClipboard('response-ref-{{ $doc->id }}', this)">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                <div class="code-box-content">
                                    <pre id="response-ref-{{ $doc->id }}" class="scrollable-box">
{{ $doc->example_resource ?? 'No response data available' }}
                                    </pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="testing-section">
                    <div class="testing-header mb-3">
                        <h3 class="test-title"><i class="fas fa-flask text-warning"></i> Test this API</h3>
                        <p class="test-description">Modify parameters and test the API endpoint</p>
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

                        <div class="mb-3">
                            <label class="form-label">Headers (JSON)</label>
                            <textarea name="headers" class="form-control code-textarea" rows="6" placeholder='{"Authorization":"Bearer ..."}'>{{ $doc->header ?? '{}' }}</textarea>
                        </div>

                        @if(in_array($doc->type ?? 'GET', ['POST','PUT','PATCH','DELETE']))
                            <div class="mb-3">
                                <label class="form-label">Body (JSON)</label>
                                <textarea name="body" class="form-control code-textarea" rows="8" placeholder='{"name":"test"}'>{{ $doc->example_request ?? '{}' }}</textarea>
                            </div>
                        @endif

                        <input type="hidden" name="api_id" value="{{ $doc->id }}">
                    </form>
                </div>

                @if(request('api_id') == $doc->id && ($requestInfo || $responseInfo))
                    <div class="results-section mt-4" id="results-{{ $doc->id }}">
                        <div class="results-header mb-3">
                            <h3 class="results-title"><i class="fas fa-chart-line text-success"></i> Test Results</h3>
                        </div>
                        @if($responseInfo)
                            <div class="result-box">
                                <div class="result-header d-flex justify-content-between align-items-center">
                                    <h4 class="result-title"><i class="fas fa-arrow-down text-success"></i> Response Received</h4>
                                    <button class="btn btn-sm btn-outline-secondary toggle-response" data-target="response-{{ $doc->id }}">Hide</button>
                                </div>
                                <div class="result-content scrollable-box" id="response-{{ $doc->id }}">
                                    <div class="result-meta mb-3">
                                        <span class="meta-item status-{{ $responseInfo['status'] < 400 ? 'success' : 'error' }}">
                                            <strong>Status:</strong> <code>{{ $responseInfo['status'] }}</code>
                                        </span>
                                    </div>

                                    <h5>Response Body</h5>
                                    @php $body = $responseInfo['body']; @endphp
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
            </div>
        @empty
            <div class="empty-state text-center">
                <h3>No API Documents Found</h3>
            </div>
        @endforelse
    </div>

    <script>
        function copyToClipboard(elementId, button) {
            const element = document.getElementById(elementId);
            const text = element.textContent.trim();

            navigator.clipboard.writeText(text).then(() => {
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(() => { button.innerHTML = originalHTML; }, 2000);
            }).catch(() => {
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-times"></i>';
                setTimeout(() => { button.innerHTML = originalHTML; }, 2000);
            });
        }

        document.querySelectorAll('.toggle-response').forEach(btn => {
            btn.addEventListener('click', function() {
                const content = document.getElementById(this.getAttribute('data-target'));
                if (content.style.display === "none") {
                    content.style.display = "block";
                    this.textContent = "Hide";
                } else {
                    content.style.display = "none";
                    this.textContent = "Show";
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            setTimeout(() => {
                document.querySelectorAll('.alert').forEach(alert => {
                    alert.style.transition = "opacity 0.5s ease";
                    alert.style.opacity = "0";
                    setTimeout(() => alert.remove(), 500);
                });
            }, 3000);
        });
    </script>
@endsection
