<h3>Daftar Karyawan</h3>

<table border="1">
<thead>
    <tr>
        <th>No</th>
        <th>employee_name</th>
        <th>position</th>
        <th>basic_salary</th>
        <th>entry_date</th>
        <th>
            <a href="{{ route('salary.create') }}">+ Create Data </a>
        </th>
    </tr>
</thead>

<tbody>
    @foreach ($salaries as $s)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $s->employee_name }}</td> 
        <td>{{ $s->position }}</td>
        <td>{{ $s->basic_salary }}</td>
        <td>{{ $s->entry_date }}</td>

        <td>
            <a href="{{ route('salary.edit', $s->id) }}">Edit</a>

    
            <form action="{{ route('salary.destroy', $s->id) }}" method="POST" style="display:inline">
               {{ csrf_field() }}
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you want to delete this Data?')">DELETE</button>
            </form>
        </td>
    </tr>
    @endforeach
</tbody>
</table>
