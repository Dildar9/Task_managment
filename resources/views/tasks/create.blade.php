<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-600 leading-tight">
            {{ __('Create Task') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Create Task Form -->
            <div class="bg-white shadow sm:rounded-lg p-6">
                <!-- Create Task Form -->
<form action="{{ route('tasks.store') }}" method="POST"enctype="multipart/form-data">
    @csrf
    <div class="mb-4">
        <label for="title" class="block text-sm font-medium text-gray-700">Task Title</label>
        <input type="text" name="title" id="title" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" required value="{{ old('title') }}">
        @error('title')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" id="description" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" required>{{ old('description') }}</textarea>
        @error('description')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="deadline" class="block text-sm font-medium text-gray-700">Deadline</label>
        <input type="datetime-local" name="deadline" id="deadline" class="mt-1 block w-full p-2 border border-gray-300 rounded-md"  value="{{ old('deadline') }}">
        @error('deadline')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>
<div class="mb-4">
    <label for="assigned_to" class="block text-sm font-medium text-gray-700">Assign To</label>
    <select name="assigned_to[]" id="assigned_to" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" multiple required>
        <option value="assign_later">Assign Later</option> <!-- Option for Assign Later -->
        @foreach ($users as $user)
            <option value="{{ $user->id }}" {{ in_array($user->id, old('assigned_to', [])) ? 'selected' : '' }}>{{ $user->name }}</option>
        @endforeach
    </select>
    @error('assigned_to')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
    @enderror
</div>
<div class="mb-4">
        <label for="file" class="block text-sm font-medium text-gray-700">Upload File</label>
        <input type="file" name="file" id="file" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
        @error('file')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>




    <button type="submit" class="bg-blue-600 text-white p-2 rounded-md hover:bg-blue-700">Create Task</button>
</form>

            </div>
        </div>
    </div>
</x-app-layout>
