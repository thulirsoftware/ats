@extends('layouts.admin')

@section('content')
<div class="create-round-page">
    <div class="create-round-card">
        <h2 class="create-round-title">Create New Interview Round</h2>

        <form action="{{ route('interview_rounds.store') }}" method="POST" class="create-round-form">
            @csrf

            <!-- Round Name -->
            <div class="form-group">
                <label for="roundName">Round Name</label>
                <input type="text" id="roundName" name="name" value="{{ old('name') }}" required class="form-control-round">
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="roundDescription">Description</label>
                <textarea id="roundDescription" name="description" class="form-control-round">{{ old('description') }}</textarea>
            </div>

            <!-- Display Order -->
            <div class="form-group">
                <label for="displayOrder">Display Order</label>
                <input type="number" id="displayOrder" name="display_order" value="{{ old('display_order', 1) }}" required min="1" class="form-control-round">
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-create-round">Create Round</button>
        </form>
    </div>
</div>
@endsection
