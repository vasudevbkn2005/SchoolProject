@extends('layouts.app')

@section('content')
    <div class="section-content">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary"><i class="fas fa-chalkboard-teacher me-2"></i>Manage Teachers</h2>
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
                <i class="fas fa-user-plus me-1"></i> Add Teacher
            </button>
        </div>

        <!-- Teacher List Card -->
        <div class="card shadow border-0">
            <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                <strong><i class="fas fa-list me-2"></i>Teachers List</strong>
                <span class="badge bg-light text-dark">{{ $teachers->count() }} Total</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Subjects</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teachers as $index => $teacher)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $teacher->name }}</strong></td>
                                    <td>{{ $teacher->email }}</td>
                                    <td>{{ $teacher->phone }}</td>
                                    <td>
                                        @php
                                            $subjects = is_array($teacher->subjects)
                                                ? $teacher->subjects
                                                : explode(',', $teacher->subjects);
                                        @endphp
                                        @foreach ($subjects as $subject)
                                            <span class="badge bg-secondary me-1">{{ trim($subject) }}</span>
                                        @endforeach
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                            onclick="openEditModal({{ $teacher->toJson() }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" action="{{ route('teachers.destroy', $teacher->id) }}"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')"
                                                class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-user-slash fa-2x mb-2"></i><br>
                                        No teachers found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Teacher Modal -->
        <div class="modal fade" id="addTeacherModal" tabindex="-1" aria-labelledby="addTeacherModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg border-0">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add New Teacher</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('teachers.store') }}">
                        @csrf
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="teacherName" class="form-label">Full Name</label>
                                    <input type="text" id="teacherName" name="name" class="form-control"
                                        placeholder="Enter full name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="teacherEmail" class="form-label">Email</label>
                                    <input type="email" id="teacherEmail" name="email" class="form-control"
                                        placeholder="example@mail.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="teacherPhone" class="form-label">Phone</label>
                                    <input type="tel" id="teacherPhone" name="phone" class="form-control"
                                        placeholder="10-digit phone number" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="teacherSubjects" class="form-label">Subjects</label>
                                    <select multiple class="form-select" id="teacherSubjects" name="subjects[]" required>
                                        <option value="Math">Math</option>
                                        <option value="Physics">Physics</option>
                                        <option value="Chemistry">Chemistry</option>
                                        <option value="Biology">Biology</option>
                                        <option value="English">English</option>
                                        <option value="History">History</option>
                                    </select>
                                    <small class="text-muted">Hold Ctrl (Cmd) to select multiple</small>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> Save Teacher
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Edit Teacher Modal -->
        <div class="modal fade" id="editTeacherModal" tabindex="-1" aria-labelledby="editTeacherModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg border-0">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Teacher</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editTeacherForm" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" id="editTeacherId">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="editTeacherName" class="form-label">Full Name</label>
                                    <input type="text" id="editTeacherName" name="name" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label for="editTeacherEmail" class="form-label">Email</label>
                                    <input type="email" id="editTeacherEmail" name="email" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label for="editTeacherPhone" class="form-label">Phone</label>
                                    <input type="tel" id="editTeacherPhone" name="phone" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label for="editTeacherSubjects" class="form-label">Subjects</label>
                                    <select multiple class="form-select" id="editTeacherSubjects" name="subjects[]"
                                        required>
                                        <option value="Math">Math</option>
                                        <option value="Physics">Physics</option>
                                        <option value="Chemistry">Chemistry</option>
                                        <option value="Biology">Biology</option>
                                        <option value="English">English</option>
                                        <option value="History">History</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-sync-alt me-1"></i> Update Teacher
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
<script>
    function openEditModal(teacher) {
        // Set form action dynamically
        const form = document.getElementById('editTeacherForm');
        form.action = `/teachers/${teacher.id}`;  // Update route

        // Fill input fields
        document.getElementById('editTeacherName').value = teacher.name;
        document.getElementById('editTeacherEmail').value = teacher.email;
        document.getElementById('editTeacherPhone').value = teacher.phone;

        // Populate subjects (array or comma-separated string)
        const subjectSelect = document.getElementById('editTeacherSubjects');
        const selectedSubjects = Array.isArray(teacher.subjects)
            ? teacher.subjects
            : teacher.subjects.split(',').map(s => s.trim());

        Array.from(subjectSelect.options).forEach(option => {
            option.selected = selectedSubjects.includes(option.value);
        });

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('editTeacherModal'));
        modal.show();
    }
</script>
@endpush
@endsection
