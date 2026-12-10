@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Job Vacancy Details</h2>

        <a href="{{ route('job-vacancies.index') }}"
           class="btn btn-secondary">
            Back to Vacancies
        </a>
    </div>

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>{{ $jobVacancy->job_title }}</h4>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <strong>Department:</strong>
                    <p>{{ $jobVacancy->department }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Job Category:</strong>
                    <p>{{ $jobVacancy->job_category ?? 'Not specified' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Number of Positions:</strong>
                    <p>{{ $jobVacancy->number_of_positions }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Monthly Salary:</strong>
                    <p>{{ $jobVacancy->salary ?? 'Not specified' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Employment Type:</strong>
                    <p>{{ $jobVacancy->employment_type ?? 'Not specified' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Location:</strong>
                    <p>{{ $jobVacancy->location }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Application Deadline:</strong>
                    <p>{{ $jobVacancy->application_deadline }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Status:</strong>
                    <p>
                        <span class="badge bg-info">
                            {{ ucfirst($jobVacancy->status) }}
                        </span>
                    </p>
                </div>

            </div>

            <hr>

            <h5>Job Description</h5>
            <p>{{ $jobVacancy->description }}</p>

            <hr>

            <h5>Job Requirements</h5>
            <p>{{ $jobVacancy->requirements ?? 'Not specified' }}</p>

            <a href="{{ route('job-vacancies.edit', $jobVacancy->id) }}"
               class="btn btn-warning">
                Edit Vacancy
            </a>

        </div>
    </div>

</div>

@endsection