@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Header -->
    <div class="row mb-4">

        <div class="col-md-12">

            <h2 class="fw-bold">
                <i class="fas fa-history text-primary"></i>
                History Smart Dehydrator
            </h2>

            <p class="text-muted">
                Riwayat aktivitas Manual Control, Adaptive Control dan Sistem
            </p>

        </div>

    </div>


    <!-- Filter -->

    <div class="card shadow mb-4">

        <div class="card-header bg-dark text-white">

            Filter History

        </div>

        <div class="card-body">

            <form>

                <div class="row">

                    <div class="col-md-3">

                        <label>Tanggal Awal</label>

                        <input type="date" class="form-control">

                    </div>

                    <div class="col-md-3">

                        <label>Tanggal Akhir</label>

                        <input type="date" class="form-control">

                    </div>

                    <div class="col-md-3">

                        <label>Kategori</label>

                        <select class="form-control">

                            <option>Semua</option>
                            <option>Manual</option>
                            <option>Adaptive</option>
                            <option>System</option>

                        </select>

                    </div>

                    <div class="col-md-3">

                        <label>&nbsp;</label>

                        <button class="btn btn-primary w-100">

                            <i class="fas fa-search"></i>

                            Cari

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- History Table -->

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <i class="fas fa-list"></i>

            Activity History

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">No</th>

                            <th>Waktu</th>

                            <th>Jenis</th>

                            <th>Device</th>

                            <th>Aktivitas</th>

                            <th>User</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>1</td>

                            <td>27-11-2026 09:20:11</td>

                            <td>

                                <span class="badge bg-primary">

                                    Manual

                                </span>

                            </td>

                            <td>Heater 1</td>

                            <td>

                                <span class="badge bg-success">

                                    ON

                                </span>

                            </td>

                            <td>Admin</td>

                        </tr>

                        <tr>

                            <td>2</td>

                            <td>27-11-2026 09:21:32</td>

                            <td>

                                <span class="badge bg-primary">

                                    Manual

                                </span>

                            </td>

                            <td>Fan 1</td>

                            <td>

                                <span class="badge bg-danger">

                                    OFF

                                </span>

                            </td>

                            <td>Admin</td>

                        </tr>

                        <tr>

                            <td>3</td>

                            <td>27-11-2026 09:22:10</td>

                            <td>

                                <span class="badge bg-warning text-dark">

                                    Adaptive

                                </span>

                            </td>

                            <td>Set Point</td>

                            <td>

                                60°C → 62°C

                            </td>

                            <td>Admin</td>

                        </tr>

                        <tr>

                            <td>4</td>

                            <td>27-11-2026 09:23:15</td>

                            <td>

                                <span class="badge bg-warning text-dark">

                                    Adaptive

                                </span>

                            </td>

                            <td>Mode</td>

                            <td>

                                Manual → Adaptive

                            </td>

                            <td>Admin</td>

                        </tr>

                        <tr>

                            <td>5</td>

                            <td>27-11-2026 09:25:00</td>

                            <td>

                                <span class="badge bg-secondary">

                                    System

                                </span>

                            </td>

                            <td>ESP32</td>

                            <td>

                                <span class="badge bg-success">

                                    Connected

                                </span>

                            </td>

                            <td>System</td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection