<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Article</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #000000ff;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin: 60px auto;
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 25px;
        }

        p {
            font-size: 16px;
            color: #444;
            line-height: 1.6;
            white-space: pre-line; /* garde les retours à la ligne */
        }

        .buttons {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        a.button-link {
            display: inline-block;
            background-color: #5a9;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 15px;
            transition: background-color 0.2s;
        }

        a.button-link:hover {
            background-color: #4b8;
        }

        .meta {
            color: #777;
            font-size: 14px;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $article->title }}</h1>

        <div class="meta">
            <!-- Si tu as des champs comme 'created_at' ou 'updated_at', tu peux les afficher ici -->
            <p>Published: {{ $article->created_at->format('d M Y') }}</p>
        </div>

        <p>{{ $article->body }}</p>

        <div class="buttons">
            <a href="{{ route('articles.index') }}" class="button-link">Back to Articles</a>
        </div>
    </div>
</body>
</html>
