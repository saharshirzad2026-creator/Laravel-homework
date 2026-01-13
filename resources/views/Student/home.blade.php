<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="search" style="max-width:960px; padding:12px 8px; margin:0 auto;">
        <form action={{ URL('student') }} method="GET" style="border:1px solid black; padding:10px 10px; max-width:700px; margin:0 auto; width:100%; display:flex;">
            @csrf
            <input style="border:1px solid black; padding:10px 10px; width:80%;" type="text" name="search" id="search">
            <button type="submit" style="padding:15px 10px; background-color:blue; color:white;">Search</button>
        </form>
        <table style="border:1px solid black; width:100%; margin-top:8px; border-collapse:collapse;">
            <tr>
                <th style="border:1px solid black; background-color:blue; color:white; padding:8px 10px;">ID</th>
                <th style="border:1px solid black; background-color:blue; color:white; padding:8px 10px;">Name</th>
                <th style="border:1px solid black; background-color:blue; color:white; padding:8px 10px;">LastName</th>
                <th style="border:1px solid black; background-color:blue; color:white; padding:8px 10px;">Score</th>
                <th style="border:1px solid black; background-color:blue; color:white; padding:8px 10px;" colspan="2">Delete or Update</th>
            </tr>
            @foreach ($students as  $student)
            <tr>
                <td style="border:1px solid black; padding:12px 12px;">{{ $student->id }}</td>
                <td style="border:1px solid black; padding:12px 12px;">{{ $student->name }}</td>
                <td style="border:1px solid black; padding:12px 12px;">{{ $student->lastName }}</td>
                <td style="border:1px solid black; padding:12px 12px;">{{ $student->score }}</td>
                <td style="border:1px solid black; padding:12px 12px; color:black; text-decoration:none;"><a href="{{ URL('student/update/').'/'.$student->id }}">Update</a></td>
                <td style="border:1px solid black; padding:12px 12px;">
                    <form action="{{ URL('student/delete', $student->id) }}" method="post" onsubmit="return confirm('Are you sure you want to delete this student?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
        <div style="display:flex; flex-direction:row; gap:8px;">
            {{ $students->appends(request()->query())->links() }}
        </div>
    </div>
</body>
</html>
