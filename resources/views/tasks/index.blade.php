@extends('layouts.app')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-medium text-gray-700">All Tasks</h2>
    <a href="{{ route('tasks.create') }}"
       class="bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
        + Add Task
    </a>
</div>

@if($tasks->isEmpty())
<div class="text-center py-16 text-gray-400">
    <p class="text-sm">No tasks yet. Create one to get started.</p>
</div>
@else
<div class="bg-white rounded-xl border border-gray-200 divide-y divide-gray-100">
    @foreach($tasks as $task)
    <div class="flex items-center justify-between px-5 py-4">

        <div class="flex-1 min-w-0 mr-4">
            <p class="text-sm font-medium text-gray-900 truncate">{{ $task->title }}</p>
            @if($task->description)
            <p class="text-xs text-gray-400 mt-0.5 truncate">{{ $task->description }}</p>
            @endif
        </div>

        <div class="flex items-center gap-3">
            @php
                $statusStyle = match($task->status) {
                    'completed'   => 'bg-green-50 text-green-700',
                    'in_progress' => 'bg-yellow-50 text-yellow-700',
                    default       => 'bg-gray-100 text-gray-500',
                };
            @endphp
            <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $statusStyle }}">
                {{ str_replace('_', ' ', ucfirst($task->status)) }}
            </span>
            
            <div class="flex items-center justify-center gap-3">
              <a href="{{ route('tasks.edit', $task) }}"
              class="text-xs text-blue-600 hover:underline">Edit</a>
              
              <form method="POST" action="{{ route('tasks.destroy', $task) }}"
              onsubmit="return confirm('Delete this task?')" class="flex items-center justify-center">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-red-500 hover:underline">Delete</button>
            </form>
          </div>
        </div>

    </div>
    @endforeach
</div>

{{ $tasks->links() }}
@endif

@endsection