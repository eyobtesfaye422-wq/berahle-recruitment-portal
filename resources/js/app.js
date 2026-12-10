<!DOCTYPE html>
<html>

<head>

<title>
Berahle Health Office - HR Dashboard
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-success text-white">

<h3>
Applicant Management Dashboard
</h3>

</div>



<div class="card-body">


@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif



<table class="table table-bordered table-striped">


<thead class="table-dark">

<tr>

<th>No</th>
<th>Name</th>
<th>Job</th>
<th>Phone</th>
<th>Education</th>
<th>CV</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>



<tbody>


@foreach($applicants as $applicant)


<tr>

<td>
{{ $loop->iteration }}
</td>


<td>
{{ $applicant->full_name }}
</td>


<td>
{{ $applicant->jobVacancy->title ?? 'N/A' }}
</td>


<td>
{{ $applicant->phone }}
</td>


<td>
{{ $applicant->education }}
</td>


<td>

@if($applicant->cv)

<a href="{{ asset('storage/'.$applicant->cv) }}"
target="_blank"
class="btn btn-sm btn-info">

View CV

</a>

@else

No CV

@endif

</td>



<td>

{{ $applicant->status }}

</td>



<td>


<form method="POST"
action="{{ route('admin.applicants.status',$applicant->id) }}">


@csrf

@method('PATCH')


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


<button class="btn btn-primary btn-sm mt-2">

Update

</button>


</form>


</td>


</tr>


@endforeach


</tbody>


</table>


</div>


</div>


</div>


</body>

</html>