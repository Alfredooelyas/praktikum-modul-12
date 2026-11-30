
<div class="d-flex flex-wrap gap-1">
    <a href="{{ route('employees.show', ['employee' => $employee->id]) }}"
        class="btn btn-outline-dark btn-sm">
        Detail
    </a>

    <a href="{{ route('employees.edit', ['employee' => $employee->id]) }}"
        class="btn btn-outline-dark btn-sm">
        Edit
    </a>

    <form action="{{ route('employees.destroy', ['employee' => $employee->id]) }}"
        method="POST" class="mb-0">
        @csrf
        @method('delete')

        <button type="submit" class="btn btn-outline-dark btn-sm">
            Hapus
        </button>
    </form>
</div>
