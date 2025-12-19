<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Posts</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 800px;
            width: 100%;
            padding: 40px;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .search-form input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .search-form input:focus {
            outline: none;
            border-color: #667eea;
        }

        .search-form button {
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .search-form button:hover {
            background: #764ba2;
        }

        .results {
            margin-top: 30px;
        }

        .no-results {
            text-align: center;
            color: #999;
            padding: 40px 20px;
            font-size: 16px;
        }

        .post-item {
            border-left: 4px solid #667eea;
            background: #f9f9f9;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 5px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .post-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .post-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .post-content {
            color: #666;
            line-height: 1.6;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .post-meta {
            font-size: 12px;
            color: #999;
        }

        .results-count {
            color: #667eea;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Search Posts</h1>

        <form method="GET" action="{{ route('posts.search') }}" class="search-form">
            <input
                type="text"
                name="q"
                placeholder="Search posts by title or content..."
                value="{{ $query ?? '' }}"
                autocomplete="off"
            >
            <button type="submit">Search</button>
        </form>

        <div class="results">
            @if (!empty($query))
                @if (count($posts) > 0)
                    <div class="results-count">Found {{ count($posts) }} result(s)</div>
                    @foreach ($posts as $post)
                        <div class="post-item">
                            <div class="post-title">{{ $post->title }}</div>
                            <div class="post-content">{{ $post->content }}</div>
                            <div class="post-meta">ID: {{ $post->id }} • Created: {{ $post->created_at->format('M d, Y') }}</div>
                        </div>
                    @endforeach
                @else
                    <div class="no-results">No posts found matching "{{ $query }}"</div>
                @endif
            @else
                <div class="no-results">Enter a search term to find posts</div>
            @endif
        </div>
    </div>
</body>
</html>
