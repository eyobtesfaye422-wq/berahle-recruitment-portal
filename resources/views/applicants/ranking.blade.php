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


<table class="table table-bordered">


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

</tr>

</thead>


<tbody>


@foreach($rankings as $index=>$rank)


<tr>

<td>
{{ $index + 1 }}
</td>


<td>
{{ $rank->applicant->full_name }}
</td>


<td>

{{ $rank->applicant->jobVacancy->title ?? 'N/A' }}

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


</tr>


@endforeach


</tbody>


</table>


</div>

</div>


</div>


</body>

</html>
<h2>Berahle Health Office - Candidate Ranking</h2>

<table border="1" width="100%">
<tr>
    <th>Rank</th>
    <th>Applicant</th>
    <th>Vacancy</th>
    <th>Technical</th>
    <th>Experience</th>
    <th>Communication</th>
    <th>Professionalism</th>
    <th>Total</th>
</tr>

@foreach($rankings as $index=>$rank)

<tr>
<td>{{ $index+1 }}</td>
<td>{{ $rank->applicant->name }}</td>
<td>{{ $rank->applicant->vacancy }}</td>
<td>{{ $rank->technical_score }}</td>
<td>{{ $rank->experience_score }}</td>
<td>{{ $rank->communication_score }}</td>
<td>{{ $rank->professionalism_score }}</td>
<td><b>{{ $rank->total_score }}</b></td>
</tr>

@endforeach

</table>