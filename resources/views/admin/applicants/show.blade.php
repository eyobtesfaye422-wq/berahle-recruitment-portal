<!DOCTYPE html>
<html>

<head>

<title>
Applicant Profile
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-success text-white d-flex justify-content-between">

<h3>
Berahle Health Office - Applicant Profile
</h3>


<a href="{{ route('admin.applicants') }}"
class="btn btn-light btn-sm">

Back

</a>


</div>


<div class="card-body">


<div class="row">


<div class="col-md-6">


<div class="card mb-3">


<div class="card-header bg-primary text-white">

Personal Information

</div>


<div class="card-body">


<p>
<strong>Name:</strong>
{{ $applicant->full_name }}
</p>


<p>
<strong>Phone:</strong>
{{ $applicant->phone }}
</p>


<p>
<strong>Email:</strong>
{{ $applicant->email }}
</p>


<p>
<strong>Education:</strong>
{{ $applicant->education }}
</p>


<p>
<strong>Experience:</strong>
{{ $applicant->experience }} years
</p>


</div>

</div>


</div>




<div class="col-md-6">


<div class="card mb-3">


<div class="card-header bg-info text-white">

Application Information

</div>


<div class="card-body">


<p>

<strong>Vacancy:</strong>

@if($applicant->jobVacancy)

{{ $applicant->jobVacancy->title }}

@else

N/A

@endif

</p>



<p>

<strong>Status:</strong>

<span class="badge bg-warning text-dark">

{{ $applicant->status }}

</span>


</p>



<p>

<strong>Applied Date:</strong>

{{ $applicant->created_at->format('d M Y') }}

</p>


</div>


</div>


</div>


</div>





<div class="card mb-3">


<div class="card-header bg-dark text-white">

Curriculum Vitae

</div>


<div class="card-body">


@if($applicant->cv)


<a href="{{ asset('storage/'.$applicant->cv) }}"
target="_blank"
class="btn btn-primary">

View CV

</a>



<a href="{{ asset('storage/'.$applicant->cv) }}"
download
class="btn btn-success">

Download CV

</a>


@else


<div class="alert alert-warning">

No CV uploaded

</div>


@endif


</div>


</div>





<div class="card">


<div class="card-header bg-secondary text-white">

HR Decision Update

</div>


<div class="card-body">


<form method="POST"
action="{{ route('admin.applicants.status',$applicant->id) }}">


@csrf

@method('PATCH')



<div class="row">


<div class="col-md-8">


<select name="status"
class="form-select">


<option value="Pending">
Pending
</option>


<option value="Shortlisted">
Shortlisted
</option>


<option value="Interview">
Interview
</option>


<option value="Selected">
Selected
</option>


<option value="Rejected">
Rejected
</option>


</select>


</div>



<div class="col-md-4">


<button class="btn btn-success w-100">

Update Status

</button>


</div>


</div>


</form>


</div>


</div>



</div>


</div>


<div class="card mt-4">


<div class="card-header bg-warning">

<h5>
Interview Scoring
</h5>

</div>



<div class="card-body">


<form method="POST"
action="{{ route('admin.interview.score') }}">


@csrf


<input type="hidden"
name="applicant_id"
value="{{ $applicant->id }}">



<div class="row">


<div class="col-md-3">

<label>
Technical
</label>

<input type="number"
name="technical_score"
class="form-control"
min="0"
max="25" required>

</div>



<div class="col-md-3">

<label>
Experience
</label>

<input type="number"
name="experience_score"
class="form-control"
min="0"
max="25" required>

</div>



<div class="col-md-3">

<label>
Communication
</label>

<input type="number"
name="communication_score"
class="form-control"
min="0"
max="25" required>

</div>



<div class="col-md-3">

<label>
Professionalism
</label>

<input type="number"
name="professionalism_score"
class="form-control"
min="0"
max="25" required>

</div>


</div>



<br>


<label>
Interviewer Name
</label>

<input type="text"
name="interviewer"
class="form-control"
required>



<br>


<label>
Comments
</label>


<textarea name="comments"
class="form-control"></textarea>



<br>


<button class="btn btn-warning">

Save Interview Score

</button>


</form>


</div>

</div> <!-- Interview scoring card -->

</div> <!-- main card body -->

</div> <!-- main card -->

</div> <!-- container -->


</body>

</html>