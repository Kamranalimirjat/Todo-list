<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To-Do List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 600px;
            background: white;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        form.add-form {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        form.add-form input[type="text"] {
            flex: 1;
            min-width: 200px;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        form.add-form button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }

        .task {
            background: #fafafa;
            border-left: 5px solid #007bff;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .task-form {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: nowrap;
        }

        .task-form input[type="text"] {
            flex: 1;
            padding: 10px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .task-form button {
            padding: 10px 14px;
            font-size: 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .update {
            background-color: #28a745;
            color: white;
        }

        .delete {
            background-color: #dc3545;
            color: white;
        }

        @media (max-width: 600px) {
            form.add-form,
            .task-form {
                flex-direction: column;
                align-items: stretch;
            }

            .task-form input,
            .task-form button,
            form.add-form input,
            form.add-form button {
                width: 100%;
            }

            .task-form {
                gap: 12px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>My To-Do List</h1>

    <!-- Add Task Form -->
    <form method="POST" action="{{ route('tasks.store') }}" class="add-form">
        @csrf
        <input type="text" name="title" placeholder="Enter new task..." required>
        <button type="submit">Add Task</button>
    </form>

    <!-- Task List -->
    @foreach($tasks as $task)
        <div class="task">
            <form action="{{ route('tasks.update', $task) }}" method="POST" class="task-form">
                @csrf
                @method('PUT')
                <input type="text" name="title" value="{{ $task->title }}" />
                <button type="submit" name="action" value="update" class="update">Update</button>
                <button type="submit" name="action" value="delete" class="delete"
                    onclick="return confirm('Are you sure you want to delete this task?')">Delete</button>
            </form>
        </div>
    @endforeach
</div>

</body>
</html>
