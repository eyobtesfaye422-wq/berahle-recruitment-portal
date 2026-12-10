<!DOCTYPE html>
<html>
<head>
    <title>Apply for Vacancy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3>Apply for: {{ $vacancy->title }}</h3>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('apply.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="job_vacancy_id" value="{{ $vacancy->id }}">

                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Education</label>
                    <input type="text" name="education" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Experience</label>
                    <input type="text" name="experience" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Upload CV</label>
                    <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                </div>

                <button type="submit" class="btn btn-success">
                    Submit Application
                </button>
            </form>

        </div>
    </div>

</div>

</body>
</html>