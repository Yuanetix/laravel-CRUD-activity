@extends('layouts.app')

@section('content')

<div class="mb-6">
    <a href="{{ route('tasks.index') }}" class="text-sm text-gray-400 hover:text-gray-600">← Back</a>
    <h2 class="text-lg font-medium text-gray-700 mt-1">New Task</h2>
</div>

<div class="bg-white rounded-xl border border-gray-200 p-6">
    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        @include('tasks._form')
    </form>
</div>

@endsection