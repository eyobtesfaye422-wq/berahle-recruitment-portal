<!DOCTYPE html>
<html>
<head>
    <title>Create Vacancy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="mb-4">
Berahle Health Office Recruitment Portal
</h2>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif


<form action="{{ route('job-vacancies.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Job Title</label>
<input type="text" name="title" class="form-control" required>
</div>


<div class="mb-3">
<label>Department</label>
<input type="text" name="department" class="form-control">
</div>


<div class="mb-3">
<label>Employment Type</label>

<select name="employment_type" class="form-control">
<option>Permanent</option>
<option>Contract</option>
<option>Temporary</option>
</select>

</div>


<div class="mb-3">
<label>Number of Positions</label>
<input type="number" name="positions" class="form-control" value="1">
</div>


<div class="mb-3">
<label>Qualification</label>
<textarea name="qualification" class="form-control"></textarea>
</div>


<div class="mb-3">
<label>Experience</label>
<textarea name="experience" class="form-control"></textarea>
</div>


<div class="mb-3">
<label>Job Description</label>
<textarea name="description" class="form-control"></textarea>
</div>


<div class="mb-3">
<label>Application Deadline</label>
<input type="date" name="deadline" class="form-control" required>
</div>


<button class="btn btn-primary">
Save Vacancy
</button>


<a href="{{ route('job-vacancies.index') }}" class="btn btn-success">
View Vacancies
</a>


</form>

</div>

</body>
</html>