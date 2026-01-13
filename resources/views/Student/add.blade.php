<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
</head>
<body>
    <div style="max-width:960px; width:100%; padding:8px 8px; margin:12px auto;">
        <div>
                @if ($errors->any())
                <ol style="list-style:decimal; background-color:red; color:white; padding:5px; list-style:inside;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ol>
                @endif
            </ul>
        </div>
        <div style="border:1px solid black; width:100%;">
            <h1 style="padding:12px 0; text-align:center; color:white; background-color:blue; font-size:25px;">Add Students</h1>
            <form enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:10px; width:80%; margin:5px auto;" action="{{ URL('student/create') }}" method="post">
                @csrf
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your Name" style="padding:15px 5px; width:100%; focus:outline:0; border:1px solid black; border-radius:12px;">
                <input type="text" name="lastname" value="{{ old('lastname') }}" placeholder="Enter your LastName" style="padding:15px 5px; width:100%; focus:outline:0; border:1px solid black; border-radius:12px;">
                <input type="number" name="score" value="{{ old('score') }}" placeholder="Enter your Score" style="padding:15px 5px; width:100%; focus:outline:0; border:1px solid black; border-radius:12px;">
                <label for="image">profile picture</label>
                <input type="file" accept="image/*" name="image" id="image" style="padding:15px 5px; width:100%; focus:outline:0; border:1px solid black; border-radius:12px;">
                <button type="submit" style="padding:15px 0; background-color:green; color:white; text-align:center;">Save</button>
            </form>
        </div>
    </div>
</body>
</html>
