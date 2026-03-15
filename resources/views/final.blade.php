<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Character Dictionary</title>
    <style>
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            background: #f8f8f8; 
            margin: 0; 
            color: #222; 
        }
        .header { 
            background: #fff; 
            padding: 20px; 
            text-align: center; 
            border-bottom: 1px solid #ddd; 
            font-size: 22px; 
            font-weight: bold; 
        }
        .container { 
            width: 80%; 
            margin: 30px auto; 
        }
        .title { 
            font-size: 20px; 
            margin-bottom: 15px; 
        }
        .create-btn { 
            background: #000; 
            color: #fff; 
            padding: 10px 16px; 
            border: none; 
            font-size: 14px; 
            cursor: pointer; 
            margin-bottom: 20px; 
            text-decoration: none;
        }
        .card { 
            background: white; 
            border: 1px solid #ddd; 
            padding: 18px; 
            margin-bottom: 12px; 
            position: relative; 
        }
        .card h3 { margin: 0 0 8px 0; font-size: 18px; }
        .card p { margin: 4px 0; color: #555; }

        /* === NO JAVASCRIPT DROPDOWN === */
        .actions {
            position: absolute;
            top: 18px;
            right: 18px;
        }
        .actions details {
            position: relative;
        }
        .actions summary {
            background: none;
            border: 1px solid #ccc;
            padding: 6px 12px;
            font-size: 13px;
            cursor: pointer;
            list-style: none;           /* removes the arrow */
            display: inline-block;
        }
        .actions summary::-webkit-details-marker {
            display: none;
        }
        .actions summary:after {
            content: " ▼";
        }
        .dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 35px;
            background: white;
            border: 1px solid #ddd;
            min-width: 110px;
            z-index: 10;
        }
        details[open] .dropdown {
            display: block;
        }
        .dropdown a, .dropdown button {
            display: block;
            padding: 10px 16px;
            color: #222;
            text-decoration: none;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
        }
        .dropdown a:hover, .dropdown button:hover {
            background: #f0f0f0;
        }
        .alert { 
            padding: 10px; 
            background: #e8f0e8; 
            border: 1px solid #c3d9c3; 
            margin-bottom: 15px; 
        }
    </style>
</head>
<body>

<div class="header">Character Dictionary</div>

<div class="container">
    <div class="title">Characters</div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <a href="/characters/create" class="create-btn">⊕ Create character</a>

    @forelse ($characters as $character)
        <div class="card">
            <h3>{{ $character->name }}</h3>
            <p>{{ $character->power }}</p>
            <p>{{ $character->universe }}</p>

            <div class="actions">
                <!-- NO JAVASCRIPT - just <details> -->
                <details>
                    <summary>Actions</summary>
                    <div class="dropdown">
                        <a href="/characters/{{ $character->id }}/edit">Edit</a>
                        
                        <form action="/characters/{{ $character->id }}" method="POST" onsubmit="return confirm('Delete this character?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </div>
                </details>
            </div>
        </div>
    @empty
        <p>No characters yet.</p>
    @endforelse
</div>

</body>
</html>