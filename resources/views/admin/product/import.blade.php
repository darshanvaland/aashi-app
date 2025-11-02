@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Import Products from Excel</h4>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('product.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Select Excel File (.xlsx or .xls)</label>
            <input type="file" name="import_file" class="form-control" required>
            @error('import_file')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">
            <i class="icofont-upload me-2"></i>Import Products
        </button>
        <a href="{{ route('sample.download') }}" class="btn btn-secondary">
            <i class="icofont-download me-2"></i>Download Sample
        </a>
    </form>
</div>
@endsection
