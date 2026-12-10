@extends('layouts.app')

@section('content')

<div class="container mt-4">


<div class="d-flex justify-content-between mb-4">

<h2>
Applicant Details
</h2>


<a href="{{ route('admin.applicants') }}"
class="btn btn-secondary">

Back to Applicants

</a>

</div>



<div class="card shadow">


<div class="card-header bg-success text-white">

<h4>
{{ $applicant->full_name }}
</h4>

</div>



<div class="card-body">


<div class="row">


<div class="col-md-6">


<h5>Personal Information</h5>


<table class="table table-bordered">


<tr>

<th>Name</th>

<td>
{{ $applicant->full_name }}
</td>

</tr>


<tr>

<th>Phone</th>

<td>
{{ $applicant->phone }}
</td>

</tr>


<tr>

<th>Email</th>

<td>
{{ $applicant->email }}
</td>

</tr>


<tr>

<th>Education</th>

<td>
{{ $applicant->education }}
</td>

</tr>


<tr>

<th>Experience</th>

<td>
{{ $applicant->experience }}
</td>

</tr>


</table>


</div>




<div class="col-md-6">


<h5>Application Information</h5>


<table class="table table-bordered">


<tr>

<th>Vacancy</th>

<td>

@if($applicant->jobVacancy)

{{ $applicant->jobVacancy->title }}

@else

N/A

@endif

</td>

</tr>


<tr>

<th>Status</th>

<td>

<span class="badge bg-warning text-dark">

{{ $applicant->status }}

</span>

</td>

</tr>


<tr>

<th>Applied Date</th>

<td>

{{ $applicant->created_at }}

</td>

</tr>


</table>


</div>


</div>




<hr>


<h5>
Curriculum Vitae
</h5>


@if($applicant->cv)


<a href="{{ asset('storage/'.$applicant->cv) }}"
target="_blank"
class="btn btn-primary">

Open CV

</a>


<a href="{{ asset('storage/'.$applicant->cv) }}"
download
class="btn btn-success">

Download CV

</a>



<iframe
src="{{ asset('storage/'.$applicant->cv) }}"
width="100%"
height="600"
class="mt-3">

</iframe>


@else


<div class="alert alert-warning">

No CV Uploaded

</div>


@endif



<hr>


<h5>
Interview Management
</h5>


<div class="alert alert-info">

Interview scheduling will be added next.

</div>



</div>


</div>


</div>


@endsection