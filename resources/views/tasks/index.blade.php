<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-600 leading-tight">
            {{ __('Task Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
    @if($errors->any())
    <div class="bg-red-500 text-white p-3 mb-4">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Task List Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold text-gray-700">All Tasks</h3>

                    <table class="min-w-full bg-white border-collapse border border-gray-200 mt-4">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left">Task ID</th>
                                <th class="px-4 py-2 text-left">Title</th>
                                <th class="px-4 py-2 text-left">Description</th>
                                <th class="px-4 py-2 text-left">Deadline</th>
                                <th class="px-4 py-2 text-left">Assigned To</th>
                                <th class="px-4 py-2 text-left">Created By</th>
                                <th class="px-4 py-2 text-left">Status</th>
                                <th class="px-4 py-2 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $task)
                            {{-- @dd($task->extdeadline->new_deadline); --}}
                                <tr> <td class="border px-4 py-2">
                                   {{($task->id) }} <!-- Truncate the title -->
                                        </td>
                                    <td class="border px-4 py-2">
                                   {{ \Illuminate\Support\Str::limit($task->title, 20) }} <!-- Truncate the title -->
                                        </td>
                                   <td class="border px-4 py-2">
                                       {{ \Illuminate\Support\Str::limit($task->description, 50) }} <!-- Truncate the description -->
                                    </td>
                                  <td class="border px-4 py-2">
    @if($task->deadline)
        {{ \Carbon\Carbon::parse($task->deadline)->format('F j, Y, g:i A') }}
    @else
        <!-- If deadline is null, display an empty value -->
        <span class="text-gray-500">No deadline set</span>
    @endif
</td>
                                                <td class="border px-4 py-2">
                                                             @foreach ($task->users as $user)
                                                                 <p>{{ $user->name }}</p>
                                                             @endforeach
                                                         </td>
                                                         
                                    <td class="border px-4 py-2">{{$task->created_by}}</td>
                                    <td class="border px-4 py-2">{{ ucfirst($task->status) }}</td>
                                    <td class="border px-4 py-2">
                                         @if(Auth::user()->type == 'POC' )
                                          <!-- Admin Action: Edit -->
                                            <a href="{{ route('tasks.edit', $task->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a> |
                                           
                                         
                                            <!-- Admin Action: Delete with Confirmation -->
                                            <button class="text-red-600 hover:text-red-800" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $task->id }}">
                                                Delete
                                            </button> |
                                        @if(Auth::user()->type == 'POC' && $task->status == 'new')
                                            <!-- Admin Action: Assign -->
                                            <button class="text-blue-600 hover:text-blue-800" data-bs-toggle="modal" data-bs-target="#assignModal{{ $task->id }}">
                                                Assign
                                            </button> |

                                        @endif
                                        
                                           
                                            @if(Auth::user()->type != 'POC')
                                            <button class="text-blue-600 hover:text-blue-800" data-bs-toggle="modal" data-bs-target="#deadlineModal{{ $task->id }}">
                                                RFD
                                            </button> |
                                           
                                            @endif

                                        @if(Auth::user()->type == 'POC' && $task->status != 'new')
                                            <!-- Admin Action: Unassign -->
                                            <button class="text-red-600 hover:text-red-800" data-bs-toggle="modal" data-bs-target="#unassignModal{{ $task->id }}">
                                                Unassign
                                            </button> |
                                             <button class="text-blue-600 hover:text-blue-800" data-bs-toggle="modal" data-bs-target="#approveDeadlineModal{{ $task->id }}">
                                                A/D
                                            </button> |
                                        @endif
                                         {{-- @if(Auth::user()->type == 'POC' && $task->status == 'finalized' )
                                            <a href="{{ route('tasks.complete', $task->id) }}" class="text-blue-600 hover:text-blue-800">Complete</a> |
                                         @endif --}}

                                         @endif
                                             <button class="text-red-600 hover:text-red-800" data-bs-toggle="modal" data-bs-target="#viewModal{{ $task->id }}">
                                                   View
                                            </button>
                                       @if((Auth::user()->type == 'SQA' && $task->status == 'new') || (Auth::user()->type == 'Developer' && $task->status == 'new') || (Auth::user()->type == 'SQA' && $task->status == 'sqa_testing'))
                                            <!-- Developer Action: Accept Task -->
                                            <a href="{{ route('tasks.accept', $task->id) }}" class="text-green-600 hover:text-green-800">Accept</a> |
                                        @endif

                                       @if(Auth::user()->type == 'Developer' && $task->status == 'developing' && $task->users->contains('id', Auth::user()->id))
                                           <!-- Developer Action: Complete Task -->
                                           <a href="{{ route('tasks.complete', $task->id) }}" class="text-blue-600 hover:text-blue-800">Complete</a> |
                                       @endif

                                        @if((Auth::user()->type == 'SQA' && $task->status == 'sqa_testing') || (Auth::user()->type == 'POC' && $task->status == 'finalized'))
                                            <!-- SQA Action: Complete / Revise Task -->
                                            <a href="{{ route('tasks.complete', $task->id) }}" class="text-green-600 hover:text-green-800">Complete</a> |
                                            <button class="text-blue-600 hover:text-blue-800" data-bs-toggle="modal" data-bs-target="#revisionModal{{ $task->id }}">
                                                Revise
                                            </button> |
                                        @endif

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        <a href="{{ route('tasks.create') }}" class="text-blue-600 hover:text-blue-800">Create New Task</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Assign Modal -->
    @foreach ($tasks as $task)
    <div class="modal fade" id="assignModal{{ $task->id }}" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignModalLabel">Assign Task: {{ $task->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tasks.assign', $task->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-4">
                        <label for="assigned_to" class="text-sm font-medium text-gray-700">Assign to</label>
                        <select name="assigned_to[]" id="assigned_to" class="form-select mt-1 block w-full" multiple required>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" 
                                    {{ in_array($user->id, old('assigned_to', $task->users->pluck('id')->toArray())) ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Assign Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for viewing the task details -->
<div class="modal fade" id="viewModal{{ $task->id }}" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewModalLabel">View Task: {{ $task->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Task Details -->
                <div class="mb-4">
                    <label for="title" class="text-sm font-medium text-gray-700">Title</label>
                    <p>{{ $task->title }}</p>
                </div>

                <div class="mb-4">
                    <label for="description" class="text-sm font-medium text-gray-700">Description</label>
                    <p>{{ $task->description }}</p>
                </div>
<div class="mb-4">
    <label for="deadline" class="text-sm font-medium text-gray-700">Deadline</label>
    @if($task->deadline)
        <p>{{ \Carbon\Carbon::parse($task->deadline)->format('F j, Y') }}</p>
    @else
        <p class="text-gray-500">No deadline selected</p>
    @endif
</div>

                <!-- File Download Section -->
                @if($task->file_path)
                    <div class="mb-4">
                        <label for="file" class="text-sm font-medium text-gray-700">File</label>
                        <a href="{{ route('tasks.download', $task->id) }}" class="text-blue-600 hover:text-blue-800">Download Task File</a>
                    </div>
                @else
                    <p>No file uploaded for this task.</p>
                @endif

                <!-- Revisions Section -->
                @if($task->revisions->isNotEmpty())
                    <div class="mt-4">
                        <h5 class="text-lg font-semibold">Revisions:</h5>
                        <ul>
                            @foreach($task->revisions as $revision)
                                <li class="mb-2">
                                    <strong>{{ $revision->type }} Revision</strong>
                                    <p>{{ $revision->details }}</p>
                                    @if($revision->revision_file)
                                        <!-- Download link for revision file -->
                                        <a href="{{ route('tasks.download', ['taskId' => $task->id, 'revisionId' => $revision->id]) }}" class="text-blue-600 hover:text-blue-800">Download Revision File</a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <p>No revisions available for this task.</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


 {{-- recission modal --}}
<div class="modal fade" id="revisionModal{{ $task->id }}" tabindex="-1" aria-labelledby="revisionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="revisionModalLabel">Revision for Task: {{ $task->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tasks.revise', $task->id) }}" method="POST" enctype="multipart/form-data" >
                @csrf
                <div class="modal-body">
                    <div class="mb-4">
                        <label for="type" class="text-sm font-medium text-gray-700">Revision Type</label>
                        <select name="type" id="type" class="form-select mt-1 block w-full" required>
                            <option value="SQA">SQA</option>
                            <option value="POC">POC</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="details" class="text-sm font-medium text-gray-700">Revision Details</label>
                        <textarea name="details" id="details" rows="4" class="form-control mt-1 block w-full" required>{{ old('details') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="revision_file" class="text-sm font-medium text-gray-700">Revision File (optional)</label>
                        <input type="file" name="revision_file" id="revision_file" class="form-control mt-1 block w-full" />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit Revision</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Deadline Modal -->
<div class="modal fade" id="deadlineModal{{ $task->id }}" tabindex="-1" aria-labelledby="deadlineModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deadlineModalLabel">Request for Deadline: {{ $task->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tasks.request-extension', $task->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    @if($task->deadline) <!-- Check if old_deadline exists -->
                    <div class="mb-4">
                        <label for="old_deadline" class="text-sm font-medium text-gray-700">Old Deadline</label>
                        <!-- Use an input type text to display the formatted date with time -->
                        <input type="text" name="old_deadline" id="old_deadline" 
                               value="{{ \Carbon\Carbon::parse($task->deadline)->format('F j, Y, g:i A') }}" 
                               class="form-control mt-1 block w-full" disabled>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label for="new_deadline" class="text-sm font-medium text-gray-700">New Deadline</label>
                        <input type="datetime-local" name="new_deadline" id="new_deadline" class="form-control mt-1 block w-full" required>
                    </div>

                    <div class="mb-4">
                        <label for="reason" class="text-sm font-medium text-gray-700">Reason for Extension</label>
                        <textarea name="reason" id="reason" rows="4" class="form-control mt-1 block w-full" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Request Extension</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal for Admin to Approve/Disapprove -->
<div class="modal fade" id="approveDeadlineModal{{ $task->id }}" tabindex="-1" aria-labelledby="approveDeadlineModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveDeadlineModal">Approve Deadline Extension: {{ $task->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tasks.approve-extension', $task->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                   <div class="mb-4">
    <label for="old_deadline" class="text-sm font-medium text-gray-700">Old Deadline</label>
    <!-- Change the input to type="text" to display the formatted date -->
    <input type="text" name="old_deadline" id="old_deadline" 
           value="{{ optional($task->extdeadline)->old_deadline ? \Carbon\Carbon::parse($task->extdeadline->old_deadline)->format('F j, Y, g:i A') : '' }}" 
           class="form-control mt-1 block w-full" disabled>
</div>

<div class="mb-4">
    <label for="new_deadline" class="text-sm font-medium text-gray-700">New Deadline</label>
    <!-- Change the input to type="text" to display the formatted date -->
    <input type="text" name="new_deadline" id="new_deadline" 
           value="{{ optional($task->extdeadline)->new_deadline ? \Carbon\Carbon::parse($task->extdeadline->new_deadline)->format('F j, Y, g:i A') : '' }}" 
           class="form-control mt-1 block w-full" disabled>
</div>


                    <div class="mb-4">
                        <label for="reason" class="text-sm font-medium text-gray-700">Reason</label>
                        <textarea name="reason" id="reason" rows="4" class="form-control mt-1 block w-full" disabled>{{ optional($task->extdeadline)->reason }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="text-sm font-medium text-gray-700">Approve/Disapprove</label>
                        <select name="status" id="status" class="form-select mt-1 block w-full">
                            <option value="approved">Approve</option>
                            <option value="disapproved">Disapprove</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal{{ $task->id }}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Delete Task: {{ $task->title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this task?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Task</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

   <!-- Unassign Modal -->
<div class="modal fade" id="unassignModal{{ $task->id }}" tabindex="-1" aria-labelledby="unassignModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="unassignModalLabel">Unassign Task: {{ $task->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tasks.unassign', $task->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-4">
                        <label for="assigned_to" class="text-sm font-medium text-gray-700">Unassign Task</label>
                        <select name="assigned_to[]" id="assigned_to" class="form-select mt-1 block w-full" multiple>
                            <!-- Unassign All option -->
                            <option value="unassign_all" class="text-gray-500">Unassign All</option> 

                            <!-- Loop through users to display assigned users -->
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" 
                                    {{ in_array($user->id, $task->users->pluck('id')->toArray()) ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-gray-500 mt-2">Select users to unassign or choose "Unassign All" to remove all users from this task.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Unassign Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

</div>

    @endforeach
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</x-app-layout>
