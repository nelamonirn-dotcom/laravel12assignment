<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

  <h1>Student Entry</h1>
    <a href="{{route('students.index')}}"> Back to index</a>
    @session("success")
    <P>{{ $value }}</P>
    @endsession

    <h1>Student Batch Entry</h1>
    <form action="{{route('batches.store')}}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Enter batch name"><br> <br>
        <input type="number" name="round" placeholder="Enter batch round"><br> <br>
        <button type="submit">Submit</button>

    </form>
  


    <form action="{{route('students.store')}}" method="POST">
        @csrf
        <label for="">Name:</label><br>
        <input type="text" name="name" placeholder="Enter your name"><br>
        @error('name')
        <p>{{ $message }}</p>
        @enderror
        <label for="">E-mail:</label><br>
        <input type="text" name="email" placeholder="Enter email"><br>
        <label for="">Phone:</label><br>
        <input type="text" name="phone" placeholder="Enter Phone number"><br>
        <label for="">Gender:</label><br>
        <input type="radio" name="gender" value="male">Male
        <input type="radio" name="gender" value="female">Female <br>
        <select name="batch">
            <option value="" selected disabled>Select one</option>
            @foreach($batches as $batch)
            <option value="{{$batch['id']}}">{{$batch['name']}} - {{$batch['round']}}</option>
            @endforeach
        </select><br>
        <button type="submit">Submit</button>

    </form>
</body>

</html>