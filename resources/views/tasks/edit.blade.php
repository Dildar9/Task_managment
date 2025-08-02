<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-600 leading-tight">
            {{ __('Edit Task') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Edit Task Form -->
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Task Title</label>
                        <input type="text" name="title" id="title" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" value="{{ $task->title }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" id="description" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" required>{{ $task->description }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="deadline" class="block text-sm font-medium text-gray-700">Deadline</label>
                        <input type="date" name="deadline" id="deadline" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" value="{{ \Carbon\Carbon::parse($task->deadline)->format('Y-m-d') }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700">Assign To</label>
                        <select name="assigned_to" id="assigned_to" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" required>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @if($task->assigned_to == $user->id) selected @endif>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white p-2 rounded-md hover:bg-blue-700">Update Task</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
