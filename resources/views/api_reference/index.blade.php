@extends('app')

@section('title', 'Api Reference')
@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>API Reference</h1>
            <a href="{{ route('documents.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Endpoint
            </a>
        </div>

        @if($document->isEmpty())
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-file-alt" style="font-size: 4rem; color: #6c757d;"></i>
                </div>
                <h3 class="text-muted">No End Point Found</h3>
                <p class="text-muted mb-4">Start by creating your first API documentation.</p>
                <a href="{{ route('documents.create') }}" class="btn btn-primary">
                    Create First Document
                </a>
            </div>
        @else
            <div class="row">
                @foreach($document as $doc)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="badge bg-{{ $doc->type === 'GET' ? 'success' : ($doc->type === 'POST' ? 'primary' : ($doc->type === 'PUT' ? 'warning' : 'danger')) }}">
                                    {{ $doc->type }}
                                </span>
                                <small class="text-muted">{{ $doc->created_at->format('M d, Y') }}</small>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title">{{ $doc->title }}</h5>
                                <p class="card-text text-muted">
                                    {{ Str::limit($doc->description, 100) }}
                                </p>

                                @if($doc->base_url)
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-link"></i> {{ Str::limit($doc->base_url, 30) }}
                                        </small>
                                    </div>
                                @endif
                            </div>

                            <div class="card-footer bg-transparent d-flex justify-content-between">
                                <form action="{{ route('documents.toggleStatus', $doc->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="btn btn-sm {{ $doc->status === 'active' ? 'btn-success' : 'btn-secondary' }}">
                                        {{ ucfirst($doc->status) }}
                                    </button>
                                </form>

                                <div class="btn-group">
                                    <a href="{{ route('documents.show', $doc->id) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="{{ route('documents.edit', $doc->id) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this document?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination if needed -->
            <div class="d-flex justify-content-center mt-4">
                <nav>
                    <p class="text-muted">Total: {{ $document->count() }} documents</p>
                </nav>
            </div>
        @endif
    </div>

@endsection
