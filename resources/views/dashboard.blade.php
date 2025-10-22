@extends('templates.base')

@section('title', 'Dashboard')

@section('body')
<header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">DashboardApp</a>
</header>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse bg-dark">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link active text-light" aria-current="page" href="#">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="#">Usuarios</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="#">Roles</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="#">Configuración</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="#">Reportes</a></li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom border-secondary">
                <h1 class="h2">Dashboard</h1>
            </div>

            <canvas class="my-4 w-100 bg-dark" id="myChart" width="900" height="380"></canvas>

            <h2>Usuarios Recientes</h2>
            <div class="table-responsive small">
                <table class="table table-dark table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Última sesión</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tableData as $row)
                        <tr>
                            <td>{{ $row['usuario'] }}</td>
                            <td>{{ $row['email'] }}</td>
                            <td>{{ $row['rol'] }}</td>
                            <td>{{ $row['estado'] }}</td>
                            <td>{{ $row['ultima_sesion'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
@endsection

@section('scripts')
<script>
const ctx = document.getElementById('myChart').getContext('2d');
const myChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Semana 1', 'Semana 2', 'Semana 3', 'Semana 4'],
        datasets: [{
            label: 'Usuarios Activos',
            data: [12, 19, 14, 21],
            borderColor: 'rgb(0, 200, 255)',
            backgroundColor: 'rgba(0, 200, 255, 0.2)',
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: 'white' } },
        },
        scales: {
            x: { ticks: { color: 'white' }, grid: { color: '#2c2c2c' } },
            y: { ticks: { color: 'white' }, grid: { color: '#2c2c2c' } }
        }
    }
});
</script>
@endsection
