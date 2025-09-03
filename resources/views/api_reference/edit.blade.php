@extends('app')
@section('title', 'Api Reference')

@section('content')
    <div class="container">
        <h1>Edit Document</h1>

        <form action="{{ route('documents.update', $document->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required value="{{ old('title', $document->title) }}">
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control">{{ old('description', $document->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label>Type</label>
                <select name="type" class="form-control">
                    <option value="">Select Type</option>
                    <option value="GET" {{ old('type', $document->type) == 'GET' ? 'selected' : '' }}>GET</option>
                    <option value="POST" {{ old('type', $document->type) == 'POST' ? 'selected' : '' }}>POST</option>
                    <option value="PUT" {{ old('type', $document->type) == 'PUT' ? 'selected' : '' }}>PUT</option>
                    <option value="DELETE" {{ old('type', $document->type) == 'DELETE' ? 'selected' : '' }}>DELETE</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Base URL</label>
                <input type="text" name="base_url" class="form-control" value="{{ old('base_url', $document->base_url) }}">
            </div>

            <div class="mb-3">
                <label>Request (JSON)</label>
                <textarea name="example_request" class="form-control" rows="5">{{ old('example_request', is_string($document->example_request) ? $document->example_request : json_encode($document->example_request, JSON_PRETTY_PRINT)) }}</textarea>
            </div>

            <div class="mb-3">
                <label>Response (JSON)</label>
                <textarea name="example_resource" class="form-control" rows="5">{{ old('example_resource', is_string($document->example_resource) ? $document->example_resource : json_encode($document->example_resource, JSON_PRETTY_PRINT)) }}</textarea>
            </div>

            <div class="mb-3">
                <label>Headers (JSON)</label>
                <textarea name="header" class="form-control" rows="4">{{ old('header', is_string($document->header) ? $document->header : json_encode($document->header, JSON_PRETTY_PRINT)) }}</textarea>
            </div>

            <button class="btn btn-success">Update</button>
            <a href="{{ route('documents.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
