@extends('layouts.admin')

@section('content')
    <h1>Create Job</h1>

    <form action="{{ route('jobs.store') }}" method="POST">
        @csrf
        @include('admin.jobs.form', ['job' => null])
        <button type="submit" class="btn btn-success">Submit</button>
    </form>
@endsection
