<x-app-layout>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Dashboard Card Container with a refined design -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Total Tasks Card -->
                <div class="bg-gradient-to-r from-indigo-500 to-indigo-400 shadow-xl rounded-lg p-6 hover:shadow-2xl transition-all duration-300 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white p-4 rounded-full shadow-md">
                            <i class="fas fa-tasks text-indigo-600 text-xl"></i> <!-- Icon -->
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white">Total Tasks</h3>
                            <p class="text-3xl font-bold text-white mt-2">{{ $totalTasks }}</p>
                        </div>
                    </div>
                    <p class="text-white opacity-75">Total tasks in the system.</p>
                </div>

                <!-- Tasks In Progress Card -->
                <div class="bg-gradient-to-r from-yellow-500 to-yellow-400 shadow-xl rounded-lg p-6 hover:shadow-2xl transition-all duration-300 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white p-4 rounded-full shadow-md">
                            <i class="fas fa-spinner text-yellow-600 text-xl"></i> <!-- Icon -->
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white">Tasks In Progress</h3>
                            <p class="text-3xl font-bold text-white mt-2">{{ $tasksInProgress }}</p>
                        </div>
                    </div>
                    <p class="text-white opacity-75">Tasks currently being worked on.</p>
                </div>

                <!-- Completed Tasks Card -->
                <div class="bg-gradient-to-r from-green-500 to-green-400 shadow-xl rounded-lg p-6 hover:shadow-2xl transition-all duration-300 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white p-4 rounded-full shadow-md">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i> <!-- Icon -->
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white">Completed Tasks</h3>
                            <p class="text-3xl font-bold text-white mt-2">{{ $completedTasks }}</p>
                        </div>
                    </div>
                    <p class="text-white opacity-75">Tasks that are completed and finalized.</p>
                </div>

            </div>

            <!-- Task Management Section -->
            <div class="mt-8">
                <h3 class="text-xl font-semibold text-gray-800">Task Management</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">
                    <!-- View All Tasks Button -->
                    <div class="bg-white shadow-lg rounded-lg p-6 hover:bg-blue-50 transition-all duration-300 hover:scale-105">
                        <a href="{{ route('tasks.index') }}" class="text-blue-600 hover:text-blue-700">
                            <h4 class="font-medium">View All Tasks</h4>
                            <p class="text-gray-500">Browse and manage all tasks in the system.</p>
                        </a>
                    </div>

                    <!-- Create New Task Button -->
                    <div class="bg-white shadow-lg rounded-lg p-6 hover:bg-blue-50 transition-all duration-300 hover:scale-105">
                        <a href="{{ route('tasks.create') }}" class="text-blue-600 hover:text-blue-700">
                            <h4 class="font-medium">Create New Task</h4>
                            <p class="text-gray-500">Add a new task to the system.</p>
                        </a>
                    </div>
                </div>
            </div>

            <!-- User Management Section (Only for Admin/Supervisor) -->
            @can('admin') <!-- If Admin or Supervisor role -->
            <div class="mt-8">
                <h3 class="text-xl font-semibold text-gray-800">User Management</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">
                    <div class="bg-white shadow-lg rounded-lg p-6 hover:bg-blue-50 transition-all duration-300 hover:scale-105">
                        <a href="{{ route('users.index') }}" class="text-blue-600 hover:text-blue-700">
                            <h4 class="font-medium">View Users</h4>
                            <p class="text-gray-500">Manage user details and roles.</p>
                        </a>
                    </div>
                </div>
            </div>
            @endcan

            <!-- Reports Section (Placeholder for future features) -->
            <div class="mt-8">
                <h3 class="text-xl font-semibold text-gray-800">Reports</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">
                    <div class="bg-white shadow-lg rounded-lg p-6 hover:bg-blue-50 transition-all duration-300 hover:scale-105">
                        <a href="{{ route('reports.index') }}" class="text-blue-600 hover:text-blue-700">
                            <h4 class="font-medium">View Reports</h4>
                            <p class="text-gray-500">View system and task reports.</p>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
