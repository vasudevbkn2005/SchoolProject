@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-graduation-cap me-2"></i>School Students</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#schoolStudentModal" onclick="resetModal()">
            <i class="fas fa-plus"></i> Add Student
        </button>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Class</th>
                <th>Mobile</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->class }}</td>
                    <td>{{ $student->mobile }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick='openEditModal(@json($student))'>
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" action="{{ route('school-students.destroy', $student->id) }}" class="d-inline" onsubmit="return confirm('Delete this student?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="schoolStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add/Edit School Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="schoolStudentForm" method="POST" action="{{ route('school-students.store') }}">
                @csrf
                <input type="hidden" id="schoolStudentId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="schoolStudentName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Class</label>
                        <select class="form-select" id="schoolStudentClass" name="class" required>
                            <option value="">Select Class</option>
                            @foreach(['Grade 8', 'Grade 9', 'Grade 10', 'Grade 11', 'Grade 12'] as $grade)
                                <option value="{{ $grade }}">{{ $grade }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mobile</label>
                        <input type="tel" class="form-control" id="schoolStudentMobile" name="mobile" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Student</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditModal(student) {
        document.getElementById('schoolStudentId').value = student.id;
        document.getElementById('schoolStudentName').value = student.name;
        document.getElementById('schoolStudentClass').value = student.class;
        document.getElementById('schoolStudentMobile').value = student.mobile;
        const form = document.getElementById('schoolStudentForm');
        form.action = `/school-students/${student.id}`;
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        methodInput.id = 'methodInput';
        if (!document.getElementById('methodInput')) {
            form.appendChild(methodInput);
        }
        const modal = new bootstrap.Modal(document.getElementById('schoolStudentModal'));
        modal.show();
    }

    function resetModal() {
        document.getElementById('schoolStudentForm').reset();
        document.getElementById('schoolStudentForm').action = "{{ route('school-students.store') }}";
        document.getElementById('schoolStudentId').value = '';
        const methodInput = document.getElementById('methodInput');
        if (methodInput) {
            methodInput.remove();
        }
    }
</script>
@endpush
