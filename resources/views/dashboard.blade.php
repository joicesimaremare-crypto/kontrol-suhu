@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold">
                <i class="fas fa-sliders-h text-primary"></i>
                Adaptive Control
            </h2>

            <p class="text-muted">
                Pengaturan dan Monitoring Adaptive Temperature Control
            </p>
        </div>
    </div>

    <!-- ================================= -->
    <!-- STATUS HEATER DAN FAN -->
    <!-- ================================= -->

    <div class="row">

        @foreach($devices as $device)

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card relay-card shadow">

                <div class="card-body text-center">

                    @if($device->device_type=="heater")

                        <i class="fas fa-fire fa-3x text-danger mb-3"></i>

                    @else

                        <i class="fas fa-fan fa-3x text-info mb-3"></i>

                    @endif

                    <h4>{{ $device->device_name }}</h4>

                    @if($device->status)

                        <span class="badge bg-success px-4 py-2">
                            ON
                        </span>

                    @else

                        <span class="badge bg-danger px-4 py-2">
                            OFF
                        </span>

                    @endif

                    <hr>

                    <p>Relay : {{ $device->relay_number }}</p>

                    <p>GPIO : {{ $device->gpio_pin }}</p>

                </div>

            </div>

        </div>

        @endforeach

    </div>


    <!-- ================================= -->
    <!-- STATUS ADAPTIVE -->
    <!-- ================================= -->

    <div class="card shadow mb-4">

        <div class="card-header bg-dark text-white">

            <i class="fas fa-brain"></i>

            Status Adaptive Control

        </div>

        <div class="card-body">

            <div class="row text-center">

                <div class="col-md-3">

                    <h6>Status</h6>

                    @if($setting->enable)

                        <span class="badge bg-success">

                            ENABLE

                        </span>

                    @else

                        <span class="badge bg-danger">

                            DISABLE

                        </span>

                    @endif

                </div>

                <div class="col-md-3">

                    <h6>Mode</h6>

                    <strong>

                        {{ ucfirst($setting->mode) }}

                    </strong>

                </div>

                <div class="col-md-3">

                    <h6>Target</h6>

                    <strong>

                        {{ $setting->set_point }}

                        °C

                    </strong>

                </div>

                <div class="col-md-3">

                    <h6>Range</h6>

                    <strong>

                        {{ $setting->temp_min }}

                        °C

                        -

                        {{ $setting->temp_max }}

                        °C

                    </strong>

                </div>

            </div>

        </div>

    </div>


    <!-- ================================= -->
    <!-- PARAMETER ADAPTIVE -->
    <!-- ================================= -->

    <div class="card shadow">

        <div class="card-header bg-warning">

            <strong>

                Adaptive Parameter

            </strong>

        </div>

        <div class="card-body">

            <div class="row text-center">

                <div class="col-md-3">

                    <h6>Hysteresis</h6>

                    {{ $setting->hysteresis }} °C

                </div>

                <div class="col-md-3">

                    <h6>Tolerance</h6>

                    {{ $setting->tolerance }} °C

                </div>

                <div class="col-md-3">

                    <h6>Sampling Time</h6>

                    {{ $setting->sampling_time }} s

                </div>

                <div class="col-md-3">

                    <h6>Heater Delay</h6>

                    {{ $setting->heater_delay }} s

                </div>

            </div>

        </div>

    </div>

</div>

@endsection