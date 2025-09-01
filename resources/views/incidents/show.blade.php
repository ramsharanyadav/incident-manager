@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Incident Details Card --}}
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Incident #{{ $incident->incident_id }}</h5>
             <a href="{{ route('incidents.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
       
        <div class="card-body">
            <h6 class="text-muted">Incident Information</h6>
            <table class="table table-sm">
                <tr>
                    <th>Type:</th>
                    <td>{{ $incident->type }}</td>
                </tr>
                <tr>
                    <th>Priority:</th>
                    <td>{{ $incident->priority }}</td>
                </tr>
                <tr>
                    <th>Status:</th>
                    <td>{{ $incident->status }}</td>
                </tr>
                <tr>
                    <th>Reported At:</th>
                    <td>{{ $incident->reported_at->format('d-m-Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Details:</th>
                    <td>{{ $incident->incident_details }}</td>
                </tr>
            </table>

            <hr>

            <h6 class="text-muted">Reporter Information</h6>
            <table class="table table-sm">
                <tr>
                    <th>Name:</th>
                    <td>
                        @if($incident->user)
                            {{ $incident->user->full_name ?? $incident->user->first_name }}
                        @else
                            {{ $incident->reporter_name }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td>{{ $incident->user->email ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Mobile Number:</th>
                    <td>{{ $incident->user->mobile_number ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>
    </div>

</div>
@endsection
