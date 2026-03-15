<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Character</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; background: #f8f8f8; margin: 0; color: #222; }
        .form-box {
            width: 80%;
            max-width: 500px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
        }
        h1 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            font-size: 14px;
            margin-bottom: 18px;
        }
        .btn-row {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }
        .add-btn {
            background: #000;
            color: white;
            padding: 10px 20px;
            border: none;
            font-size: 14px;
            cursor: pointer;
        }
        .cancel-btn {
            background: white;
            border: 1px solid #ccc;
            padding: 10px 20px;
            color: #222;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h1>Edit Character</h1>
        
        <!-- Beginner way: just write the URL with ID -->
        <form action="/characters/{{ $character->id }}" method="POST">
            @csrf
            @method('PUT')
            
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $character->name) }}" required>

            <label>Power</label>
            <input type="text" name="power" value="{{ old('power', $character->power) }}" required>

            <label>Universe</label>
            <input type="text" name="universe" value="{{ old('universe', $character->universe) }}" required>

            <div class="btn-row">
                <button type="submit" class="add-btn">Update Character</button>
                <a href="/" class="cancel-btn">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>