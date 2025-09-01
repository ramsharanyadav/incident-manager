@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Incident</h5>
            <a href="{{ route('incidents.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left-circle"></i> Back to List
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('incidents.update', $incident) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Incident Details</label>
                    <textarea name="incident_details" rows="3" class="form-control shadow-sm">{{ old('incident_details', $incident->incident_details) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Priority</label>
                    <select name="priority" class="form-select shadow-sm">
                        @foreach(['High', 'Medium', 'Low'] as $p)
                            <option value="{{ $p }}" @selected($incident->priority == $p)>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select shadow-sm">
                        @foreach(['Open', 'In progress', 'Closed'] as $s)
                            <option value="{{ $s }}" @selected($incident->status == $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save"></i> Update Incident
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
