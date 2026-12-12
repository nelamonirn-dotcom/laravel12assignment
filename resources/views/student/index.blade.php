<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>All Students</h2>
    <a href="{{route('students.create')}}">New Students</a>
    <table border="1">
        <tr>
            <th>id</th>
            <th>name</th>
            <th>email</th>
            <th>gender</th>
        </tr>
        @foreach($student as $st)
        <tr>

            <td>{{$st->id}}</td>
            <td>{{$st->name}}</td>
            <td>{{$st->email}}</td>
            <td>{{$st->gender}}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>