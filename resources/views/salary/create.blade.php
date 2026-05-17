<form action="{{ route('salary.store') }}" method="POST">
   {{ csrf_field() }}

    <label>Name:</label>
    <input type="text" name="name" required>
    <br>

    <label>Position:</label>
    <input type="text" name="position" required>
    <br>

    <label>Basic Salary:</label>
    <input type="number" name="basic_salary" required>
    <br>

    <label>Entry Date:</label>
    <input type="date" name="entry_date" required>
    <br>

    <button type="submit">Save</button>
</form>
