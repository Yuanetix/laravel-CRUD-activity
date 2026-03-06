@php $editing = isset($task) && $task->exists; @endphp

<div class="space-y-4">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
        <input type="text" name="title" value="{{ old('title', $task->title ?? '') }}"
               placeholder="Task title"
               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               required>
        @error('title')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Description <span class="text-gray-400 font-normal">(optional)</span></label>
        <textarea name="description" rows="3"
                  placeholder="Add a description…"
                  class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none">{{ old('description', $task->description ?? '') }}</textarea>
        @error('description')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
        <select name="status"
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @php $s = old('status', $task->status ?? 'pending'); @endphp
            <option value="pending"     {{ $s === 'pending'     ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ $s === 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed"   {{ $s === 'completed'   ? 'selected' : '' }}>Completed</option>
        </select>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="bg-blue-600 text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-blue-700 transition-colors">
            {{ $editing ? 'Update Task' : 'Create Task' }}
        </button>
        <a href="{{ route('tasks.index') }}" class="text-sm text-gray-400 hover:text-gray-600">Cancel</a>
    </div>

</div>