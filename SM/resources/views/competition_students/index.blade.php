    @extends('layouts.app')

    @section('content')
        <div class="container mt-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-user-graduate me-2"></i>Competition Students</h2>
                <button class="btn btn-primary" onclick="openCreateModal()">
                    <i class="fas fa-plus"></i> Add Student
                </button>
            </div>

            <table class="table table-bordered table-hover shadow-sm">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Subjects</th>
                        <th>Mobile</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($competitionStudents as $student)
                        <tr>
                            <td>{{ $student->name }}</td>
                            <td>{{ implode(', ', $student->subjects ?? []) }}</td>
                            <td>{{ $student->mobile }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick='openEditModal(@json($student))'>
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="{{ route('competition-students.destroy', $student->id) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this student?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
    
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Competition Student Modal -->
        <div class="modal fade" id="competitionStudentModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content shadow-lg rounded-3">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="modalTitle">Add Student</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="competitionStudentForm" method="POST">
                        @csrf
                        <input type="hidden" id="competitionStudentId" name="id">
                        <div id="putMethod"></div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" id="competitionStudentName" name="name"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subjects</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach (['Math', 'Physics', 'Chemistry', 'Biology', 'English', 'History'] as $subject)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="subjects[]"
                                                value="{{ $subject }}" id="subject_{{ $subject }}">
                                            <label class="form-check-label"
                                                for="subject_{{ $subject }}">{{ $subject }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mobile</label>
                                <input type="tel" class="form-control" id="competitionStudentMobile" name="mobile"
                                    required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success" id="modalSubmitBtn">Save Student</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endsection

    @push('scripts')
        <script>
            function resetForm() {
                document.getElementById('competitionStudentForm').reset();
                document.getElementById('competitionStudentId').value = '';
                document.getElementById('putMethod').innerHTML = '';
                document.querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = false);
            }

            function openCreateModal() {
                resetForm();
                document.getElementById('modalTitle').innerText = 'Add Student';
                document.getElementById('modalSubmitBtn').innerText = 'Save Student';
                document.getElementById('competitionStudentForm').action = '{{ route('competition-students.store') }}';
                const modal = new bootstrap.Modal(document.getElementById('competitionStudentModal'));
                modal.show();
            }

            function openEditModal(student) {
                resetForm();

                document.getElementById('modalTitle').innerText = 'Edit Student';
                document.getElementById('modalSubmitBtn').innerText = 'Update Student';
                document.getElementById('competitionStudentId').value = student.id;
                document.getElementById('competitionStudentName').value = student.name;
                document.getElementById('competitionStudentMobile').value = student.mobile;

                const selectedSubjects = Array.isArray(student.subjects) ?
                    student.subjects :
                    student.subjects?.split(',') || [];

                selectedSubjects.forEach(sub => {
                    const checkbox = document.querySelector(`#subject_${sub}`);
                    if (checkbox) checkbox.checked = true;
                });

                document.getElementById('competitionStudentForm').action = `/competition-students/${student.id}`;
                document.getElementById('putMethod').innerHTML = '<input type="hidden" name="_method" value="PUT">';

                const modal = new bootstrap.Modal(document.getElementById('competitionStudentModal'));
                modal.show();
            }
        </script>
@endpush
