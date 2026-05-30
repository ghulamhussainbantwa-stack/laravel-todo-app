<!DOCTYPE html>
<html>
<head>
    <title>Meri Todo List</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f5f5f5; }
        .box { background: white; padding: 20px; max-width: 400px; margin: auto; border-radius: 10px; }
        input { padding: 10px; width: 70%; }
        button { padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        li { margin: 10px 0; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Meri Todo List 📝</h1>
        
        <!-- Naya task add karne ka form -->
        <form action="/add" method="POST">
            @csrf
            <input type="text" name="title" placeholder="Naya task likho..." required>
            <button type="submit">Add</button>
        </form>

        <hr>

        <!-- Database se aane wale saare tasks -->
        <ul>
            @forelse($tasks as $task)
                <li>{{ $task->title }}</li>
            @empty
                <li>Abhi koi task nahi hai</li>
            @endforelse
        </ul>
    </div>
</body>
</html>