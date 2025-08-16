<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Assigned: {{ $task->title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9fafb;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            color: #1f2937;
        }
        .task-details {
            margin-bottom: 20px;
        }
        .task-details h4 {
            margin-bottom: 10px;
            font-size: 18px;
            color: #4b5563;
        }
        .task-details p {
            margin: 5px 0;
            font-size: 16px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
        }
        .footer p {
            font-size: 14px;
            color: #9ca3af;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            color: white;
            background-color: #4CAF50;
            border-radius: 5px;
            text-decoration: none;
        }
        .button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h2>Task Assigned: {{ $task->title }}</h2>
        </div>
        
        <div class="task-details">
            <h4>Task Details:</h4>
            <p><strong>Title:</strong> {{ $task->title }}</p>
            <p><strong>Description:</strong> {{ $task->description }}</p>
            <p><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($task->deadline)->format('F j, Y, g:i A') }}</p>
        </div>

        <div class="task-details">
            <h4>Assigned Users:</h4>
            <ul>
                @foreach ($assignedUsers as $user)
                    <li>{{ $user->name }}</li>
                @endforeach
            </ul>
        </div>

        <div class="footer">
            <p>If you have any questions, feel free to <a href="mailto:support@example.com">contact us</a>.</p>
            <a href="{{ url('/tasks/' . $task->id) }}" class="button">View Task</a>
        </div>
    </div>

</body>
</html>
