@extends('layout.main')

@section('main')
<div class="container">
    <h2>Student</h2>

    {{-- Alert Messages --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Search Form --}}
    <form action="{{ route('students-grantpermission.form') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-5">
                <label>Student ID</label>
                <input type="text" name="student_id" value="{{ isset($student_id) ? $student_id : '' }}" class="form-control" required>
            </div>
            <div class="col-md-5">
                <label>Offer No</label>
                <input type="text" name="offer_no" value="{{ isset($offer_no) ? $offer_no : '' }}" class="form-control" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </div>
    </form>

    {{-- Update Form --}}
    @if($exam)
        <hr>
        <form action="{{ route('students-grantpermission.update', [$exam->student_id, $exam->offer_no]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mt-3">
                <label>Written Test</label>
                <input type="text" name="written_test" value="{{ isset($exam->written_test) ? $exam->written_test : '' }}" class="form-control">
            </div>

            <div class="form-group mt-2">
                <label>Written Test Obtained</label>
                <input type="text" name="written_test_obt" value="{{ isset($exam->written_test_obt) ? $exam->written_test_obt : '' }}" class="form-control">
            </div>

            <div class="form-group mt-2">
                <label>Other Grade</label>
                <input type="text" name="other_grade" value="{{ old('other_grade', $exam->other_grade) }}" class="form-control">
            </div>

            <button type="submit" class="btn btn-success mt-3">Update Record</button>
        </form>
    @endif
</div>
@endsection
