<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-600 leading-tight">
            {{ __('Assign Task') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Assign Task Form -->
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form action="{{ route('tasks.assign', $task->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700">Assign To</label>
                        <select name="assigned_to" id="assigned_to" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" required>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @if($task->assigned_to == $user->id) selected @endif>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white p-2 rounded-md hover:bg-blue-700">Assign Task</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
