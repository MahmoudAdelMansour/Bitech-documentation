@extends('app')
@section('title', 'Api Reference')

@section('content')
    <div class="container">
        <h2 class="mb-4">Add New API Documentation</h2>

        <form action="{{ route('documents.store') }}" method="POST">
            @csrf

            {{-- Title --}}
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" id="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}" required>
                @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="3">{{ old('description') }}</textarea>
                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Type --}}
            <div class="mb-3">
                <label for="type" class="form-label">API Type</label>
                <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
                    <option value="">Select Type</option>
                    <option value="GET" {{ old('type') == 'GET' ? 'selected' : '' }}>GET</option>
                    <option value="POST" {{ old('type') == 'POST' ? 'selected' : '' }}>POST</option>
                    <option value="PUT" {{ old('type') == 'PUT' ? 'selected' : '' }}>PUT</option>
                    <option value="DELETE" {{ old('type') == 'DELETE' ? 'selected' : '' }}>DELETE</option>
                </select>
                @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Base URL --}}
            <div class="mb-3">
                <label for="base_url" class="form-label">Base URL</label>
                <input type="text" name="base_url" id="base_url"
                       class="form-control @error('base_url') is-invalid @enderror"
                       value="{{ old('base_url', 'https://api.example.com') }}"
                       placeholder="https://api.example.com">
                @error('base_url')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Request JSON --}}
            <div class="mb-3">
                <label for="example_request" class="form-label">Request (JSON format)</label>
                <textarea name="example_request" id="example_request"
                          class="form-control @error('example_request') is-invalid @enderror"
                          rows="6">{{ old('example_request', json_encode(['param1' => 'value'], JSON_PRETTY_PRINT)) }}</textarea>
                @error('example_request')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Resource JSON --}}
            <div class="mb-3">
                <label for="example_resource" class="form-label">Response (JSON format)</label>
                <textarea name="example_resource" id="example_resource"
                          class="form-control @error('example_resource') is-invalid @enderror"
                          rows="6">{{ old('example_resource', json_encode(['success' => true], JSON_PRETTY_PRINT)) }}</textarea>
                @error('example_resource')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Header JSON --}}
            <div class="mb-3">
                <label for="header" class="form-label">Headers (JSON format)</label>
                <textarea name="header" id="header"
                          class="form-control @error('header') is-invalid @enderror"
                          rows="4">{{ old('header', json_encode(['Content-Type' => 'application/json'], JSON_PRETTY_PRINT)) }}</textarea>
                @error('header')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('documents.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
