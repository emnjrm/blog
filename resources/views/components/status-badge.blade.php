@props(['status' => null])

@if ($status && $status->name === 'Active')
    <span class="badge bg-success-subtle text-success-emphasis">Active</span>
@elseif ($status)
    <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $status->name }}</span>
@else
    <span class="badge bg-secondary-subtle text-secondary-emphasis">No status</span>
@endif