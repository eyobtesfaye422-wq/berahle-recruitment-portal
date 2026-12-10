<!DOCTYPE html>
<html>

<head>

<title>
Applicant Management
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-success text-white">

<h3>
Berahle Health Office - HR Applicant Dashboard
</h3>

</div>


<div class="card-body">


<!-- Search and Filter -->

<form method="GET" class="row g-2 mb-4">


<div class="col-md-4">

<input type="text"
name="search"
class="form-control"
placeholder="Search name, phone, email"
value="{{ request('search') }}">

</div>



<div class="col-md-3">

<select name="status" class="form-select">


<option value="">
All Status
</option>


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




<div class="col-md-3">

<select name="vacancy" class="form-select">


<option value="">
All Vacancies
</option>


@foreach($vacancies as $vacancy)

<option value="{{ $vacancy->id }}">

{{ $vacancy->title }}

</option>

@endforeach


</select>

</div>



<div class="col-md-2">

<button class="btn btn-success w-100">

Search

</button>

</div>


</form>





@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif





<table class="table table-bordered table-striped">


<thead class="table-dark">

<tr>

<th>#</th>
<th>Name</th>
<th>Vacancy</th>
<th>Phone</th>
<th>Email</th>
<th>Education</th>
<th>Experience</th>
<th>CV</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>



<tbody>



@forelse($applicants as $applicant)



<tr>


<td>

{{ $loop->iteration }}

</td>




<td>

{{ $applicant->full_name }}

</td>




<td>

@if($applicant->jobVacancy)

{{ $applicant->jobVacancy->title }}

@else

N/A

@endif

</td>




<td>

{{ $applicant->phone }}

</td>




<td>

{{ $applicant->email }}

</td>




<td>

{{ $applicant->education }}

</td>




<td>

{{ $applicant->experience }}

</td>




<td>


@if($applicant->cv)


<a href="{{ asset('storage/'.$applicant->cv) }}"
target="_blank"
class="btn btn-primary btn-sm">

View CV

</a>


@else

No CV


@endif


</td>





<td>


@if($applicant->status == 'Selected')


<span class="badge bg-success">
Selected
</span>


@elseif($applicant->status == 'Rejected')


<span class="badge bg-danger">
Rejected
</span>


@elseif($applicant->status == 'Interview')


<span class="badge bg-info">
Interview
</span>


@elseif($applicant->status == 'Shortlisted')


<span class="badge bg-warning text-dark">
Shortlisted
</span>


@else


<span class="badge bg-secondary">
Pending
</span>


@endif


</td>





<td>


<!-- View Applicant -->

<a href="{{ route('admin.applicants.show',$applicant->id) }}"
class="btn btn-primary btn-sm mb-2">

View

</a>





<!-- Update Status -->


<form method="POST"
action="{{ route('admin.applicants.status',$applicant->id) }}">


@csrf

@method('PATCH')



<select name="status"
class="form-select form-select-sm mb-2">



<option value="Pending"
@if($applicant->status == 'Pending') selected @endif>

Pending

</option>




<option value="Shortlisted"
@if($applicant->status == 'Shortlisted') selected @endif>

Shortlisted

</option>




<option value="Interview"
@if($applicant->status == 'Interview') selected @endif>

Interview

</option>




<option value="Selected"
@if($applicant->status == 'Selected') selected @endif>

Selected

</option>




<option value="Rejected"
@if($applicant->status == 'Rejected') selected @endif>

Rejected

</option>


</select>




<button type="submit"
class="btn btn-success btn-sm">

Update

</button>



</form>


</td>



</tr>




@empty


<tr>

<td colspan="10" class="text-center">

No applicants found

</td>

</tr>


@endforelse



</tbody>


</table>


</div>


</div>


</div>


</body>


</html>