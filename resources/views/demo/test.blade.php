<!DOCTYPE html>
<html>
<head>
    <title>Sample Data</title>
</head>
<body>

<h2>Sample List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Number</th>
    </tr>

    @foreach ($samples as $sample)
        <tr>
            <td>{{ $sample->id }}</td>
            <td>{{ $sample->full_name }}</td> {{-- accessor --}}
            <td>{{ $sample->email }}</td>
            <td>{{ $sample->number }}</td>
        </tr>
    @endforeach

</table>

</body>
</html>
