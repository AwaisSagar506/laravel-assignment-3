<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Courses</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">Course Portal</h2>

<div class="row">

@foreach($courses as $course)

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h5>{{ $course->name }}</h5>

</div>

<ul class="list-group list-group-flush">

@foreach($course->students as $student)

<li class="list-group-item">

{{ $student->name }}

</li>

@endforeach

</ul>

</div>

</div>

@endforeach

</div>

</div>

</body>
</html>