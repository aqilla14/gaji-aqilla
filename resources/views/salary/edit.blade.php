<h3>Edit Salary</h3>

<form action="{{ route('salary.update', $dataeditsalary->id) }}" method="POST">
    {{ csrf_field() }}
    @method('PUT')

    <label>Name:</label>
    <input type="text" name="name" value="{{ $dataeditsalary->name }}" required>
    <br>

    <label>Position:</label>
    <input type="text" name="position" value="{{ $dataeditsalary->position }}" required>
    <br>

    <label>Basic Salary:</label>
    <input type="number" name="basic_salary" value="{{ $dataeditsalary->basic_salary }}" required>
    <br>

    <label>Entry Date:</label>
    <input type="date" name="entry_date" value="{{ $dataeditsalary->entry_date }}" required>
    <br>

    <button type="submit">UPDATE</button>
</form>