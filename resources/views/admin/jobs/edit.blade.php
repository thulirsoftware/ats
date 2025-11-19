@extends('layouts.admin')

@section('content')
    <h1>Edit Job</h1>

    <form action="{{ route('jobs.update', $job->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.jobs.form', ['job' => $job])
        <button type="submit" class="btn btn-success">Update</button>
    </form>
@endsection
