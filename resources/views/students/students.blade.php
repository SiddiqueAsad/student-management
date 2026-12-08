<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Page</title>
</head>

<body>
    <h1>Student Management System</h1>
    <p>Welcome to student page.</p>
    <h1>Student Information</h1>
    <table border="2">
        <tr>
            <th>Name</th>
            <th>Course</th>
            <th>Marks</th>
        </tr>
        @foreach ($students as $student)
            <tr>
                <td>
                    <p>{{ $student["name"]}}</p>
                </td>
                <td>
                    <p> {{  $student["course"] }}</p>
                </td>
                <td>
                    <p> {{  $student["marks"] }}</p>
                </td>
            </tr>
        @endforeach()
    </table>
</body>

</html>