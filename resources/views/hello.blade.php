<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts with Students</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f8f9fa;
        }
        .card {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
        .desc {
            margin: 10px 0;
            color: #555;
        }
        .student {
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <h1>📚 Posts with Student Details</h1>

    @foreach ($posts as $post)
        <div class="card">
            <div class="title">{{ $post->title }}</div>
            <div class="desc">{{ $post->description }}</div>

            <div class="student">
                👤 <strong>{{ $post->student->name }}</strong>  
                ({{ $post->student->email }}, Age: {{ $post->student->age }})
            </div>
            <small>Created at: {{ $post->created_at->format('d M Y H:i') }}</small>
        </div>
    @endforeach

</body>
</html>
