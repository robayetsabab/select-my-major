<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Select My Major</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
        Select My Major
    </a>

    <div class="d-flex align-items-center gap-3">
        <span class="text-white">Admin Panel</span>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container-fluid py-4">

    <h2 class="mb-2">Admin Dashboard</h2>
    <p class="text-muted">Manage your career guidance platform.</p>

    <h4 class="mt-4 mb-3">Requirement 1: Platform Management</h4>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Student Management</h5>
                <p class="text-muted">Manage registered students.</p>
                <a href="{{ route('admin.students.index') }}" class="btn btn-primary">
                    Manage Students
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Major Management</h5>
                <p class="text-muted">Manage academic majors.</p>
                <a href="{{ route('admin.majors.index') }}" class="btn btn-primary">
                    Manage Majors
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Subfield Management</h5>
                <p class="text-muted">Manage major subfields.</p>
                <a href="{{ route('admin.subfields.index') }}" class="btn btn-primary">
                    Manage Subfields
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Skills Management</h5>
                <p class="text-muted">Manage required skills.</p>
                <a href="{{ route('admin.skills.index') }}" class="btn btn-primary">
                    Manage Skills
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Learning Roadmaps</h5>
                <p class="text-muted">Manage learning paths.</p>
                <a href="{{ route('admin.roadmaps.index') }}" class="btn btn-primary">
                    Manage Roadmaps
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Courses Management</h5>
                <p class="text-muted">Manage educational courses.</p>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-primary">
                    Manage Courses
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Certifications Management</h5>
                <p class="text-muted">Manage certifications.</p>
                <a href="{{ route('admin.certifications.index') }}" class="btn btn-primary">
                    Manage Certifications
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Career Opportunities</h5>
                <p class="text-muted">Manage career opportunities.</p>
                <a href="{{ route('admin.career-opportunities.index') }}" class="btn btn-primary">
                    Manage Opportunities
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Job Market Data</h5>
                <p class="text-muted">Manage job market information.</p>
                <a href="{{ route('admin.job-market-data.index') }}" class="btn btn-primary">
                    Manage Job Market
                </a>
            </div>
        </div>

    </div>

    <h4 class="mt-5 mb-3">Requirement 2: Content Management</h4>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Career Stories</h5>
                <p class="text-muted">Manage career stories.</p>
                <a href="{{ route('admin.career-stories.index') }}" class="btn btn-primary">
                    Manage Stories
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Senior Experiences</h5>
                <p class="text-muted">Manage senior experiences and advice.</p>
                <a href="{{ route('admin.senior-experiences.index') }}" class="btn btn-primary">
                    Manage Experiences
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Quiz Questions</h5>
                <p class="text-muted">Manage quiz questions and answers.</p>
                <a href="{{ route('admin.quiz-questions.index') }}" class="btn btn-primary">
                    Manage Quizzes
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Student Questions</h5>
                <p class="text-muted">Review and answer student questions.</p>
                <a href="{{ route('admin.student-questions.index') }}" class="btn btn-primary">
                    Manage Questions
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 h-100">
                <h5>Feedback Management</h5>
                <p class="text-muted">Review feedback and provide responses.</p>
                <a href="{{ route('admin.feedback.index') }}" class="btn btn-primary">
                    Manage Feedback
                </a>
            </div>
        </div>

    </div>

</div>

</body>
</html>
