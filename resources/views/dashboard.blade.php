@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0">Dashboard</h1>
        <p class="text-muted">Bienvenido de nuevo, {{ auth()->user()->nombre }}</p>
    </div>
</div>

<div class="row g-4">
    <!-- Tarjeta de artículos totales -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light p-3 rounded-circle me-3">
                        <i class="fas fa-box fa-2x text-dark"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Artículos</h6>
                        <h3 class="mb-0">1,234</h3>
                    </div>
                </div>
                <div class="text-muted small">
                    <span class="text-success">+12</span> este mes
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta de artículos asignados -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light p-3 rounded-circle me-3">
                        <i class="fas fa-hand-holding fa-2x text-dark"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Asignados</h6>
                        <h3 class="mb-0">567</h3>
                    </div>
                </div>
                <div class="text-muted small">
                    <span class="text-warning">+3</span> hoy
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta de empleados activos -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light p-3 rounded-circle me-3">
                        <i class="fas fa-users fa-2x text-dark"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Empleados</h6>
                        <h3 class="mb-0">89</h3>
                    </div>
                </div>
                <div class="text-muted small">
                    <span class="text-success">+2</span> nuevos
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta de mantenimientos pendientes -->
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light p-3 rounded-circle me-3">
                        <i class="fas fa-tools fa-2x text-dark"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Mantenimientos</h6>
                        <h3 class="mb-0">12</h3>
                    </div>
                </div>
                <div class="text-muted small">
                    <span class="text-danger">3</span> vencidos
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Últimas asignaciones</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Artículo</th>
                            <th>Empleado</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Laptop Lenovo ThinkPad</td>
                            <td>Juan Pérez</td>
                            <td>05/03/2026</td>
                            <td><span class="badge bg-success">Activa</span></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-dark">Ver</a>
                            </td>
                        </tr>
                        <tr>
                            <td>Monitor Dell 24"</td>
                            <td>María García</td>
                            <td>04/03/2026</td>
                            <td><span class="badge bg-warning text-dark">Devuelta</span></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-dark">Ver</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection