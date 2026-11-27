<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Control Setting - Smart Dehydrator</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .page-title{
            font-weight:700;
            color:#0d6efd;
        }

        .card{
            border:none;
            border-radius:18px;
        }

        .card-header{
            border-radius:18px 18px 0 0 !important;
        }

        .form-control,
        .form-select{
            border-radius:10px;
        }

        .btn-primary{
            border-radius:10px;
            padding:10px;
            font-weight:bold;
        }

        .icon-box{
            width:55px;
            height:55px;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#0d6efd;
            color:white;
            font-size:25px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow-lg">

                <div class="card-header bg-primary text-white">

                    <div class="d-flex align-items-center">

                        <div class="icon-box me-3">
                            <i class="fas fa-sliders-h"></i>
                        </div>

                        <div>
                            <h3 class="mb-0">
                                Smart Dehydrator
                            </h3>

                            <small>
                                Control Setting
                            </small>

                        </div>

                    </div>

                </div>

                <div class="card-body p-4">

                    @if(session('success'))

                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>

                    @endif

                    <form action="{{ url('/setting') }}" method="POST">

                        @csrf

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Mode Kontrol
                            </label>

                            <select name="mode" class="form-select">

                                <option value="manual"
                                    {{ $setting->mode=='manual' ? 'selected':'' }}>
                                    Manual
                                </option>

                                <option value="adaptive"
                                    {{ $setting->mode=='adaptive' ? 'selected':'' }}>
                                    Adaptive
                                </option>

                            </select>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Target Temperature (°C)
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                name="target_temperature"
                                value="{{ $setting->target_temperature }}"
                                min="30"
                                max="90">

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Target Humidity (%)
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                name="target_humidity"
                                value="{{ $setting->target_humidity }}"
                                min="0"
                                max="100">

                        </div>

                        <div class="d-grid">

                            <button class="btn btn-primary">

                                <i class="fas fa-save"></i>

                                Simpan Pengaturan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>