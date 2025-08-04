@extends('layouts.app')

@section('content')
<!-- School Students Section -->
<div id="school-students-section" class="section-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-graduation-cap me-2"></i>School Students</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#schoolStudentModal">
            <i class="fas fa-plus me-2"></i>Add Student
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Mobile</th>
                    <th>Fees Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schoolStudents as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->class }}</td>
                    <td>{{ $student->mobile }}</td>
                    <td>
                        @if($student->feePayments->count() > 0)
                            <span class="badge bg-success">Paid</span>
                            <button class="btn btn-sm btn-outline-info ms-2" onclick="viewHistory('school', {{ $student->id }})">
                                View History
                            </button>
                        @else
                            <span class="badge bg-warning">Pending</span>
                            <button class="btn btn-sm btn-outline-success ms-2" onclick="submitFees('school', {{ $student->id }})">
                                Submit Fees
                            </button>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-2" onclick="editSchoolStudent({{ $student }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" action="{{ route('school-students.destroy', $student) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Competition Students Section -->
<div id="competition-students-section" class="section-content" style="display: none;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-trophy me-2"></i>Competition Students</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#competitionStudentModal">
            <i class="fas fa-plus me-2"></i>Add Student
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Subjects</th>
                    <th>Mobile</th>
                    <th>Fees Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($competitionStudents as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ implode(', ', $student->subjects) }}</td>
                    <td>{{ $student->mobile }}</td>
                    <td>
                        @if($student->feePayments->count() > 0)
                            <span class="badge bg-success">Paid</span>
                            <button class="btn btn-sm btn-outline-info ms-2" onclick="viewHistory('competition', {{ $student->id }})">
                                View History
                            </button>
                        @else
                            <span class="badge bg-warning">Pending</span>
                            <button class="btn btn-sm btn-outline-success ms-2" onclick="submitFees('competition', {{ $student->id }})">
                                Submit Fees
                            </button>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-2" onclick="editCompetitionStudent({{ $student }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" action="{{ route('competition-students.destroy', $student) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Teachers Section -->
<div id="teachers-section" class="section-content" style="display: none;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-chalkboard-teacher me-2"></i>Teachers</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#teacherModal">
            <i class="fas fa-plus me-2"></i>Add Teacher
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Subjects</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teachers as $teacher)
                <tr>
                    <td>{{ $teacher->name }}</td>
                    <td>{{ $teacher->email }}</td>
                    <td>{{ $teacher->phone }}</td>
                    <td>{{ implode(', ', $teacher->subjects) }}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-2" onclick="editTeacher({{ $teacher }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
