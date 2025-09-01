@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- Search Form --}}
       <div class="search-box">
            <input type="text" id="incidentSearch" placeholder="Search Incident ID">
            <i class="bi bi-search"></i>
        </div>

        {{-- Create Button --}}
        <a href="{{ route('incidents.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle"></i> Create Incident
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div id="ajaxIncidentTable" class="card shadow-lg border-0 rounded-3" style="display:none;">
        @include('incidents.partial_list', ['incidents' => $incidents])
    </div>

    <div id="mainIncidentTable" class="card shadow-lg border-0 rounded-3">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Incident List</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-bordered mb-0">
            <thead class="table-light">
                <tr class="text-center align-middle">
                    <th>Incident ID</th>
                    <th>Type</th>
                    <th>Reporter</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Reported At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($incidents as $incident)
                    <tr class="align-middle">
                        <td class="text-center fw-bold">{{ $incident->incident_id }}</td>
                        <td>{{ $incident->type }}</td>
                        <td>{{ $incident->reporter_name }}</td>
                        <td class="text-center">
                            @if($incident->priority == 'High')
                                <span class="badge bg-danger">High</span>
                            @elseif($incident->priority == 'Medium')
                                <span class="badge bg-warning text-dark">Medium</span>
                            @else
                                <span class="badge bg-info">Low</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($incident->status == 'Closed')
                                <span class="badge bg-secondary">Closed</span>
                            @else
                                <span class="badge bg-info">{{ $incident->status }}</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $incident->reported_at->format('d-m-Y H:i') }}</td>
                        <td class="text-center">
                            <a href="{{ route('incidents.edit', $incident) }}" 
                               class="btn btn-warning btn-sm {{ $incident->status == 'Closed' ? 'disabled' : '' }}">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="{{ route('incidents.show', $incident) }}" 
                               class="btn btn-success btn-sm">
                                <i class="bi bi-pencil-eye"></i> View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">
                            <i class="bi bi-info-circle"></i> No incidents found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</div>
@endsection

@section('js_content')
<script>
    let searchInput = document.getElementById('incidentSearch');
    let mainTable = document.getElementById('mainIncidentTable');
    let ajaxTable = document.getElementById('ajaxIncidentTable');

    searchInput.addEventListener('keyup', function() {
        let query = this.value.trim();

        if (query.length > 0) {
            fetch(`{{ route('incidents.index') }}?incident_id=${encodeURIComponent(query)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.text())
            .then(html => {
                ajaxTable.innerHTML = html;
                mainTable.style.display = 'none';
                ajaxTable.style.display = 'block';
            });
        } else {
            // Empty input → restore main table
            ajaxTable.style.display = 'none';
            mainTable.style.display = 'block';
        }
    });
</script>
@endsection
