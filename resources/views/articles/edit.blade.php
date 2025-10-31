<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Article</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            background-color: #fff;
            padding: 25px 35px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        form div {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            transition: border-color 0.2s;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: #5a9;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        button, a.button-link {
            padding: 10px 20px;
            background-color: #5a9;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        button:hover, a.button-link:hover {
            background-color: #4b8;
        }

        .error-box {
            background-color: #ffe0e0;
            border: 1px solid #ffb3b3;
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .error-box ul {
            margin: 0;
            padding-left: 20px;
            color: #d00;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Article</h1>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('articles.update', $article->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Title:</label>
                <input type="text" name="title" value="{{ $article->title }}">
            </div>

            <div>
                <label>Body:</label>
                <textarea name="body">{{ $article->body }}</textarea>
            </div>

            <div class="buttons">
                <a href="{{ route('articles.index') }}" class="button-link">Back</a>
                <button type="submit">Update</button>
            </div>
        </form>
    </div>
</body>
</html>
