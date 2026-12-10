<!DOCTYPE html>
<html>

<head>

<title>
Candidate Ranking
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-success text-white">

<h3>
Berahle Health Office - Candidate Ranking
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

<th>
Rank
</th>


<th>
Applicant
</th>


<th>
Vacancy
</th>


<th>
Technical
</th>


<th>
Experience
</th>


<th>
Communication
</th>


<th>
Professionalism
</th>


<th>
Total
</th>


<th>
Status
</th>
<th>
Action
</th>

</tr>


</thead>



<tbody>


@foreach($rankings as $index=>$rank)


<tr>


<td>
{{ $index + 1 }}
</td>



<td>
{{ $rank->applicant->full_name ?? 'N/A' }}
</td>



<td>
{{ $rank->applicant->vacancy->title ?? 'N/A' }}
</td>



<td>
{{ $rank->technical_score }}
</td>



<td>
{{ $rank->experience_score }}
</td>



<td>
{{ $rank->communication_score }}
</td>



<td>
{{ $rank->professionalism_score }}
</td>



<td>

<strong>
{{ $rank->total_score }}
</strong>

</td>



<td>


@if($index == 0)

<span class="badge bg-success">
Selected
</span>


@elseif($index == 1)

<span class="badge bg-warning text-dark">
Waiting List
</span>


@else

<span class="badge bg-danger">
Not Selected
</span>


@endif


</td>

<td>


<a href="{{ route('applicant.approve',$rank->applicant->id) }}"
class="btn btn-success btn-sm">

Approve

</a>



<a href="{{ route('applicant.waiting',$rank->applicant->id) }}"
class="btn btn-warning btn-sm">

Waiting

</a>



<a href="{{ route('applicant.reject',$rank->applicant->id) }}"
class="btn btn-danger btn-sm">

Reject

</a>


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