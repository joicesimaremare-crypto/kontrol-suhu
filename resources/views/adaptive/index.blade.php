@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h2 class="mb-4">
        <i class="fas fa-sliders-h text-primary"></i>
        Adaptive Control
    </h2>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

<form action="{{ route('adaptive.save') }}" method="POST">

@csrf

<div class="row">

<div class="col-lg-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">

Adaptive Control

</div>

<div class="card-body">

<div class="form-check form-switch mb-3">

<input class="form-check-input"
type="checkbox"
name="enable"
value="1"
checked>

<label class="form-check-label">

Enable Adaptive Control

</label>

</div>

<div class="mb-3">

<label>Mode</label>

<select
class="form-control"
name="mode">

<option value="adaptive">

Adaptive

</option>

<option value="manual">

Manual

</option>

</select>

</div>

</div>

</div>

</div>

<div class="col-lg-6">

<div class="card shadow">

<div class="card-header bg-success text-white">

Temperature Setting

</div>

<div class="card-body">

<div class="mb-3">

<label>Set Point (°C)</label>

<input
type="number"
class="form-control"
name="set_point"
value="60">

</div>

<div class="mb-3">

<label>Minimum Temperature (°C)</label>

<input
type="number"
class="form-control"
name="temp_min"
value="55">

</div>

<div class="mb-3">

<label>Maximum Temperature (°C)</label>

<input
type="number"
class="form-control"
name="temp_max"
value="65">

</div>

</div>

</div>

</div>

</div>

<br>

<div class="card shadow">

<div class="card-header bg-warning">

Adaptive Parameter

</div>

<div class="card-body">

<div class="row">

<div class="col-md-3">

<label>Hysteresis</label>

<input
type="number"
step="0.1"
name="hysteresis"
class="form-control"
value="2">

</div>

<div class="col-md-3">

<label>Tolerance</label>

<input
type="number"
step="0.1"
name="tolerance"
class="form-control"
value="1">

</div>

<div class="col-md-3">

<label>Sampling Time (s)</label>

<input
type="number"
name="sampling_time"
class="form-control"
value="5">

</div>

<div class="col-md-3">

<label>Heater Delay (s)</label>

<input
type="number"
name="heater_delay"
class="form-control"
value="10">

</div>

</div>

</div>

</div>

<br>

<button
class="btn btn-success">

<i class="fas fa-save"></i>

Save Setting

</button>

<button
type="reset"
class="btn btn-secondary">

Reset

</button>

</form>

</div>

@endsection