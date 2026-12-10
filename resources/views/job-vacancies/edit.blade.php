[06-12-2026 21:01] LOVE MY: @extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Edit Job Vacancy</h2>

    <form action="{{ route('job-vacancies.update', $jobVacancy->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>Job Title</label>
                <input type="text" name="job_title"
                       class="form-control"
                       value="{{ old('job_title', $jobVacancy->job_title) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Department / Office</label>
                <input type="text" name="department"
                       class="form-control"
                       value="{{ old('department', $jobVacancy->department) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Job Category</label>
                <input type="text" name="job_category"
                       class="form-control"
                       value="{{ old('job_category', $jobVacancy->job_category) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Number of Positions</label>
                <input type="number" name="number_of_positions"
                       class="form-control" min="1"
                       value="{{ old('number_of_positions', $jobVacancy->number_of_positions) }}"
                       required>
            </div>

            <div class="col-md-12 mb-3">
                <label>Job Description</label>
                <textarea name="description"
                          class="form-control" rows="4"
                          required>{{ old('description', $jobVacancy->description) }}</textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label>Job Requirements</label>
                <textarea name="requirements"
                          class="form-control" rows="4">{{ old('requirements', $jobVacancy->requirements) }}</textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label>Monthly Salary</label>
                <input type="number" name="salary"
                       class="form-control" min="0" step="0.01"
                       value="{{ old('salary', $jobVacancy->salary) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Employment Type</label>
                <select name="employment_type" class="form-control">
                    @foreach(['Permanent', 'Contract', 'Temporary'] as $type)
                        <option value="{{ $type }}"
                            {{ old('employment_type', $jobVacancy->employment_type) == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Work Location</label>
                <input type="text" name="location"
                       class="form-control"
                       value="{{ old('location', $jobVacancy->location) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Application Deadline</label>
                <input type="date" name="application_deadline"
                       class="form-control"
                       value="{{ old('application_deadline', $jobVacancy->application_deadline?->format('Y-m-d') ?? $jobVacancy->application_deadline) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Vacancy Status</label>
                <select name="status" class="form-control" required>
[06-12-2026 21:01] LOVE MY: @foreach(['draft', 'published', 'closed'] as $status)
                        <option value="{{ $status }}"
                            {{ old('status', $jobVacancy->status) == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <button type="submit" class="btn btn-primary">
            Update Vacancy
        </button>

        <a href="{{ route('job-vacancies.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection