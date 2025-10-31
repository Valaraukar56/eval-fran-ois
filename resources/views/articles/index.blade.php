<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #000000ff;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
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

        .success-message {
            background-color: #e6ffed;
            border: 1px solid #b2f5b5;
            color: #2b662b;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .top-bar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            background-color: #5a9;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: background-color 0.2s;
            font-size: 14px;
        }

        .btn:hover {
            background-color: #4b8;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        li {
            background-color: #fafafa;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .title a {
            color: #333;
            text-decoration: none;
            font-weight: bold;
        }

        .title a:hover {
            color: #5a9;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions a,
        .actions button {
            background-color: #5a9;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 6px 10px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            transition: background-color 0.2s;
        }

        .actions a:hover,
        .actions button:hover {
            background-color: #4b8;
        }

        .actions button.delete {
            background-color: #d66;
        }

        .actions button.delete:hover {
            background-color: #c44;
        }

        form {
            display: inline;
        }
        header{
            background-color: grey;
            border: solid red 5px;
            margin-left:25%;
            margin-right: 25%;
            justify-content: center;
            a:hover h1{
                color: pink;
                transition: 0.3s ease
            }
            a{
                text-decoration:none;
            }
        }
    </style>
</head>
<body>
<header><a href="{{ route('login') }}"><h1>Se connecter</h1></a>
</header>
    <div class="container">
        <h1>Articles</h1>

        @role('admin')
        <div class="top-bar">
            <a href="{{ route('articles.create') }}" class="btn">+ Create New Article</a>
        </div>
        @endrole

        @if (Session::get('success'))
            <div class="success-message">
                {{ Session::get('success') }}
            </div>
        @endif

        <ul>
            @forelse ($articles as $article)
                <li>
                    <div class="title">
                        <a href="{{ route('articles.show', $article->id) }}">{{ $article->title }}</a>
                    </div>
                    @role('admin')
                    <div class="actions">
                        <a href="{{ route('articles.edit', $article->id) }}">Edit</a>
                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete">Delete</button>
                        </form>
                    </div>
                    @endrole
                </li>
            @empty
                <p>No articles found.</p>
            @endforelse
		{{$articles->links()}}
        </ul>
    </div>
</body>
</html>
