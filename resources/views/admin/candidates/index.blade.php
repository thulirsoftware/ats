@extends('layouts.admin')

@section('content')
    <div class="candidate-page container py-4">

        <!-- Title -->
        <div class="candidate-page-header d-flex justify-content-between align-items-center mb-4">
            <h2 class="candidate-page-title">
                All Candidates
                <span class="badge bg-primary ms-2">{{ $candidates->total() }}</span>
            </h2>
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('candidates.index') }}" class="candidate-page-search mb-4">
            <input type="text" name="search" class="form-control candidate-page-input"
                placeholder="Search candidates by name, email, or phone" value="{{ request('search') }}">
            <button type="submit" class="btn candidate-page-btn">Search</button>
        </form>

        <!-- Candidate Table -->
        <div class="table-responsive candidate-page-table-wrapper">
            <table class="table table-hover candidate-page-table align-middle">
                <thead>
                    <tr>
                        <th>Candidate</th>
                        <th>Date Applied</th>
                        <th>Applied for</th>
                        <th>Stage</th>
                        <th>Score</th>

                        <th>Phone</th>
                        <th>Email</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($candidates as $candidate)
                        <tr class="candidate-page-row">
                            <td>
                                <a href="{{ route('candidates.show', $candidate->id) }}" class="candidate-page-link">
                                    {{ $candidate->name }}
                                </a>
                            </td>
                            <td>{{ $candidate->created_at->format('M d, Y') }}</td>
                            <td>{{ $candidate->job->title }}</td>
                            <td><span class="badge bg-info text-dark">{{ $candidate->currentRound->name ?? '-' }}</span></td>
                            <td>{{ $candidate->score }}</td>

                            <td>{{ $candidate->phone }}</td>
                            <td>{{ $candidate->email }}</td>
                            <td class="text-center">
                                <div class="candidate-page-actions">
                                    <a href="{{ route('candidates.show', $candidate->id) }}"
                                        class="btn candidate-page-btn-info">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No candidates found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $candidates->withQueryString()->links() }}
        </div>
    </div>
@endsection