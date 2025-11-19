@extends('layouts.admin')

@section('content')
<div class="jobs-page container py-4">

    <!-- Header -->
    <div class="jobs-page-header d-flex justify-content-between align-items-center mb-4">
        <h2 class="jobs-page-title">Jobs</h2>
        <a href="{{ route('jobs.create') }}" class="btn jobs-page-btn">Add Job</a>
    </div>

    <!-- Jobs Table -->
    <div class="table-responsive jobs-page-table-wrapper">
        <table class="table table-hover align-middle jobs-page-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Position Type</th>
                    <th>Location</th>
                    <th>Experience</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobs as $job)
                    <tr class="jobs-page-row">
                        <td>{{ $job->title }}</td>
                        <td><span class="badge bg-info text-dark">{{ ucfirst($job->position_type) }}</span></td>
                        <td>{{ $job->location }}</td>
                        <td>
                            @if($job->is_fresher)
                                <span class="badge bg-success">Fresher</span>
                            @else
                                {{ $job->experience_start }} - {{ $job->experience_end }} yrs
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="jobs-page-actions">
                                <a href="{{ route('jobs.edit', $job->id) }}" class="btn jobs-page-btn-warning">Edit</a>
                                <form action="{{ route('jobs.destroy', $job->id) }}" 
                                      method="POST" 
                                      class="d-inline-block"
                                      onsubmit="return confirm('Are you sure you want to delete this job?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn jobs-page-btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No jobs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $jobs->links() }}
    </div>
</div>
@endsection
