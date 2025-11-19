@extends('layouts.admin')

@section('content')
    <div class="interview-rounds-page">
        <div class="interview-rounds-header d-flex justify-content-between align-items-center mb-4">
            <h2 class="interview-rounds-title">Interview Rounds Management</h2>
            <a href="{{ route('interview_rounds.create') }}" class="btn btn-add-round">Add Round</a>
        </div>

        <div class="interview-rounds-card">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Display Order</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rounds as $round)
                        <tr>
                            <td>{{ $round->name }}</td>
                            <td>{{ $round->description }}</td>
                            <td>{{ $round->display_order }}</td>
                            <td class="text-center">
                                <a href="{{ route('interview_rounds.edit', $round->id) }}" class="btn-action edit">Edit</a>
                                <form action="{{ route('interview_rounds.destroy', $round->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action delete"
                                        onclick="return confirm('Are you sure you want to delete this round?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($rounds->isEmpty())
                        <tr>
                            <td colspan="4" class="text-center">No interview rounds found.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection