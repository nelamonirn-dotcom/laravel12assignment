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
            <th>Batch</th>
            <th>Action</th>
        </tr>
        @foreach($student as $st)
        <tr>

            <td>{{$st->id}}</td>
            <td>{{$st->name}}</td>
            <td>{{$st->email}}</td>
            <td>{{$st->gender}}</td>
            <td>{{$st->batch->name}} - {{$st->batch->round}}</td>
            <td>
                <form action="{{route('students.destroy', $st->id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>

</html>