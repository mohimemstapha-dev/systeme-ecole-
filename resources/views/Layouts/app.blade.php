<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>EduManager</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>

body{
background:#f4f6fb;
}

.sidebar{
width:250px;
height:100vh;
background:#0f172a;
position:fixed;
left:0;
top:0;
color:white;
padding:20px;
}

.sidebar a{
color:#cbd5e1;
display:block;
padding:12px;
text-decoration:none;
border-radius:8px;
margin-bottom:8px;
}

.sidebar a:hover{
background:#4f46e5;
color:white;
}

.sidebar .active{
background:#4f46e5;
}

.content{
margin-left:250px;
padding:20px;
}

.topbar{
background:white;
padding:15px;
border-radius:10px;
margin-bottom:20px;
display:flex;
justify-content:space-between;
align-items:center;
}

.card-box{
background:white;
border-radius:15px;
padding:20px;
box-shadow:0 2px 10px rgba(0,0,0,0.05);
}
.card-stat{
background:white;
border-radius:15px;
padding:20px;
box-shadow:0 2px 10px rgba(0,0,0,0.05);
transition:0.2s;
}

.card-stat:hover{
transform:translateY(-3px);
box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.icon-box{
width:45px;
height:45px;
display:flex;
align-items:center;
justify-content:center;
border-radius:10px;
font-size:20px;
}

.text-purple{
color:#6f42c1;
}

.bg-purple-subtle{
background:#f3e8ff;
}
.event-date{
width:55px;
border-radius:10px;
padding:6px;
background:#eef2ff;
}

.event-month{
font-size:11px;
color:#6366f1;
font-weight:600;
}

.event-day{
font-size:18px;
font-weight:bold;
color:#6366f1;
}

    /* Stitch UI Essentials */
    .card-stat {
        background: #fff; border-radius: 16px; padding: 24px;
        border: 1px solid #f1f1f4; box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        height: 100%; transition: all 0.3s ease;
    }
    .card-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
    .icon-box { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
    .text-purple { color: #6f42c1; } .bg-purple-subtle { background-color: #f3ebff; }

    /* Upcoming Events Styles */
    .event-date { width: 55px; border-radius: 12px; padding: 8px 0; background: #f8f9fa; border: 1px solid #edf2f7; }
    .event-month { font-size: 11px; text-transform: uppercase; font-weight: 700; color: #6366f1; }
    .event-day { font-size: 18px; font-weight: 800; color: #1a202c; }
    .btn-light-custom { background: #f8f9fa; border: 1px solid #edf2f7; color: #4a5568; font-weight: 500; border-radius: 8px; }
    .text-primary:hover i {
    transform: translateX(5px);
    transition: transform 0.3s ease;
}
.text-primary:hover i {
    transform: translateX(5px);
    transition: transform 0.3s ease;
}
.text-primary i {
    display: inline-block;
    transition: transform 0.3s ease;
}

    .table-container {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #f1f1f4;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }
    .table thead th {
        background: #f8f9fa;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
        border: none;
        padding: 15px;
    }
    .table tbody td {
        padding: 15px;
        vertical-align: middle;
        color: #1e293b;
        border-bottom: 1px solid #f1f1f4;
    }
    .status-badge {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }
    .btn-action {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        margin: 0 2px;
    }

</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">

<h4 class="mb-4">🎓 EduManager</h4>

<a href="{{ route('dashboard.index') }}" class="active">
<i class="bi bi-grid"></i> Dashboard
</a>

<a href="#">
<i class="bi bi-people"></i> Students
</a>

<a href="#">
<i class="bi bi-person-badge"></i> Teachers
</a>

<a href="#">
<i class="bi bi-building"></i> Classes
</a>

<a href="#">
<i class="bi bi-cash"></i> Payments
</a>

<a href="#">
<i class="bi bi-calendar"></i> Academic Years
</a>

<hr>

<a href="#">
<i class="bi bi-gear"></i> Settings
</a>

</div>

<!-- Content -->
<div class="content">

<!-- Topbar -->
<div class="topbar">

<input class="form-control w-50" placeholder="Search students, teachers, or reports">

<div>

<button class="btn btn-primary">
Generate Report
</button>

</div>

</div>

@yield('content')

</div>

</body>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="{{ asset('js/dashboard.js') }}"></script>
</html>
