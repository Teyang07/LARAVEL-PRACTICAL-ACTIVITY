@extends('layouts.app')

@section('title', 'User List')

@section('content')
<style>
    body{
        background-color: #E8BCF0;
    }
</style>
<h1 style="color: #B100CD">User List</h1>

{{-- Count Users --}}
<p><strong>Total Users:</strong> {{ count($users) }}</p>

{{-- Loop with @each --}}
@each('partials.user-row', $users, 'user', 'partials.no-users')

{{-- Anonymous button component --}}
<x-button class="btn-lg">Add New User</x-button>

{{-- Push scripts --}}
@push('scripts')
<script>
    console.log("Users index page loaded.");
</script>
@endpush

@endsection
