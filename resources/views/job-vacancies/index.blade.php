<!DOCTYPE html>
<html>
<head>
    <title>Berahle Health Office Vacancies</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">
Berahle Health Office Recruitment Portal
</h2>

<h4>Available Job Vacancies</h4>

<table class="table table-bordered table-striped mt-3">

<thead class="table-success">

<tr>
    <th>No</th>
    <th>Job Title</th>
    <th>Department</th>
    <th>Employment Type</th>
    <th>Deadline</th>
    <th>Action</th>
</tr>

</thead>


<tbody>

@foreach($vacancies as $vacancy)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $vacancy->title }}</td>

<td>{{ $vacancy->department }}</td>

<td>{{ $vacancy->employment_type }}</td>

<td>{{ $vacancy->deadline }}</td>


<td>

<a href="{{ route('apply',$vacancy->id) }}"
class="btn btn-primary btn-sm">

Apply Now

</a>

</td>

</tr>

@endforeach

</tbody>

</table>


</div>

</body>
</html>