@extends('layouts.admin')

@section('content')
<div class="edit-round-page">
    <div class="edit-round-card">
        <h2 class="edit-round-title">Edit Interview Round</h2>

        <form action="{{ route('interview_rounds.update', $interviewRound->id) }}" method="POST" class="edit-round-form">
            @csrf
            @method('PUT')

            <!-- Round Name -->
            <div class="form-group">
                <label for="roundName">Round Name</label>
                <input type="text" id="roundName" name="name" 
                       value="{{ old('name', $interviewRound->name) }}" required class="form-control-round">
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="roundDescription">Description</label>
                <textarea id="roundDescription" name="description" class="form-control-round">{{ old('description', $interviewRound->description) }}</textarea>
            </div>

            <!-- Display Order -->
            <div class="form-group">
                <label for="displayOrder">Display Order</label>
                <input type="number" id="displayOrder" name="display_order" 
                       value="{{ old('display_order', $interviewRound->display_order) }}" required min="1" class="form-control-round">
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-update-round">Update Round</button>
        </form>
    </div>
</div>
@endsection
