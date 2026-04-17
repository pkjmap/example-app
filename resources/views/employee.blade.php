<table>
    <tr><td>Name</td><td>Age</td><td>Salary</td></tr>
    @foreach($employees as $employee)

    <tr><td>{{ $employee->name }}</td><td>{{ $employee->age }}</td><td>{{ $employee->salary }}</td></tr>
    @endforeach
</table>