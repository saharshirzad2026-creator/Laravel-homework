<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
</head>
<body>
    <div style="max-width:960px; width:100%; padding:8px 8px; margin:12px auto;">
        <div style="border:1px solid black; width:100%;">
            <h1 style="padding:12px 0; text-align:center; color:white; background-color:blue; font-size:25px;">Update Students</h1>
            <form style="display:flex; flex-direction:column; gap:10px; width:80%; margin:5px auto;" action="{{ URL('student/edit', $student->id) }}" method="post">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $student->name }}" placeholder="Enter your Name" style="padding:15px 5px; width:100%; focus:outline:0; border:1px solid black; border-radius:12px;">
                <input type="text" name="lastname" value="{{ $student->lastName }}" placeholder="Enter your LastName" style="padding:15px 5px; width:100%; focus:outline:0; border:1px solid black; border-radius:12px;">
                <input type="number" name="score" value="{{ $student->score }}" placeholder="Enter your Score" style="padding:15px 5px; width:100%; focus:outline:0; border:1px solid black; border-radius:12px;">
                <button type="submit" style="padding:5px 0; background-color:green; color:white; text-align:center;">Update</button>
            </form>
        </div>
    </div>
</body>
</html>

