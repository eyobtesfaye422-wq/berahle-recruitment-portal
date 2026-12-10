<!DOCTYPE html>
<html>

<head>

<title>Applicant Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>


<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">


<div class="card-header bg-success text-white">

<h3>
Berahle Health Office Applicant Details
</h3>

</div>


<div class="card-body">


<h4>
Name: {{ $applicant->full_name }}
</h4>


<p>
Phone: {{ $applicant->phone }}
</p>


<p>
Email: {{ $applicant->email }}
</p>


<p>
Education: {{ $applicant->education }}
</p>


<p>
Experience: {{ $applicant->experience }}
</p>


<a href="{{ route('admin.applicants') }}"
class="btn btn-secondary">

Back

</a>


</div>


</div>

</div>


</body>

</html>