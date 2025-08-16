<x-app-layout>
     <div x-data="{ openNotifications: false }">
    <button @click="openNotifications = !openNotifications" class="relative text-gray-700 hover:text-gray-900">
        <span class="font-semibold">Notifications</span>
        <span class="absolute top-0 right-0 inline-block bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
            {{ $notifications->count() }}
        </span>
    </button>

    <!-- Notifications Dropdown -->
    <div x-show="openNotifications" @click.outside="openNotifications = false" x-transition class="absolute right-0 mt-2 w-96 rounded-md shadow-lg bg-white border border-gray-200">
        <div class="py-2 max-h-80 overflow-y-auto">
            @foreach ($notifications as $notification)
                <div class="px-4 py-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer transition duration-150 ease-in-out"
                     @click="markAsRead({{ $notification->id }})">
                    <div class="flex justify-between items-center">
                        <div class="text-gray-800 font-medium">
                            New task: {{ $notification->data['task_title'] }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                        </div>
                    </div>
                    @if(isset($notification->data['remark']) && $notification->data['remark'])
                        <div class="mt-2 text-gray-600">
                            <strong>Remark: </strong>{{ $notification->data['remark'] }}
                        </div>
                    @endif
                </div>
            @endforeach

            <!-- If no notifications -->
            @if ($notifications->isEmpty())
                <div class="px-4 py-2 text-sm text-gray-500">No notifications available.</div>
            @endif
        </div>
    </div>
</div>

<script>
    function markAsRead(notificationId) {
        fetch(`/notifications/${notificationId}/read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                _method: 'POST',
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log(data.message);
            // Optionally update UI to show that the notification is read
        })
        .catch(error => console.error('Error:', error));
    }
</script>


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

            {{-- <!-- Reports Section (Placeholder for future features) -->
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
            </div> --}}

        </div>
    </div>
</x-app-layout>
