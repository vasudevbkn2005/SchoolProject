@extends('layouts.app')

@section('content')
<!-- Competition Student Modal -->
<div class="modal fade" id="competitionStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="competitionStudentModalLabel">Add Competition Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="competitionStudentForm" method="POST" action="{{ route('competition-students.store') }}">
                @csrf
                <input type="hidden" id="competitionStudentId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="competitionStudentName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="competitionStudentName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="competitionStudentSubjects" class="form-label">Subjects</label>
                        <select multiple class="form-select" id="competitionStudentSubjects" name="subjects[]" required>
                            <option value="Math">Math</option>
                            <option value="Physics">Physics</option>
                            <option value="Chemistry">Chemistry</option>
                            <option value="Biology">Biology</option>
                            <option value="English">English</option>
                            <option value="History">History</option>
                        </select>
                        <div class="form-text">Hold Ctrl/Cmd to select multiple subjects</div>
                    </div>
                    <div class="mb-3">
                        <label for="competitionStudentMobile" class="form-label">Mobile</label>
                        <input type="tel" class="form-control" id="competitionStudentMobile" name="mobile" required>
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