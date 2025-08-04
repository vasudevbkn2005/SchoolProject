@extends('layouts.app')
@section('content')
<!-- School Student Modal -->
<div class="modal fade" id="schoolStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="schoolStudentModalLabel">Add School Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="schoolStudentForm" method="POST" action="{{ route('school-students.store') }}">
                @csrf
                <input type="hidden" id="schoolStudentId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="schoolStudentName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="schoolStudentName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="schoolStudentClass" class="form-label">Class</label>
                        <select class="form-select" id="schoolStudentClass" name="class" required>
                            <option value="">Select Class</option>
                            <option value="Grade 8">Grade 8</option>
                            <option value="Grade 9">Grade 9</option>
                            <option value="Grade 10">Grade 10</option>
                            <option value="Grade 11">Grade 11</option>
                            <option value="Grade 12">Grade 12</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="schoolStudentMobile" class="form-label">Mobile</label>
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
