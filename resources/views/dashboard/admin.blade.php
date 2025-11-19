@extends('layouts.admin')
@section('content')
    <div class="container">
        <h2>Admin Dash</h2>
        <p>Welco, <strong>{{ auth()->user()->name }}</strong> (Role: {{ auth()->user()->role }})</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

@endsection