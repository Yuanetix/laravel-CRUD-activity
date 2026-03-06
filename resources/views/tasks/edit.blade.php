@extends('layouts.app')

@section('content')

<div class="mb-6">
    <a href="{{ route('tasks.index') }}" class="text-sm text-gray-400 hover:text-gray-600">← Back</a>
    <h2 class="text-lg font-medium text-gray-700 mt-1">Edit Task</h2>
</div>

<div class="bg-white rounded-xl border border-gray-200 p-6">
    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')
        @include('tasks._form', ['task' => $task])
    </form>
</div>

@endsection