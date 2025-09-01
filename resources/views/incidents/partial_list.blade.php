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