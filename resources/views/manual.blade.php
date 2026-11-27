<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kontrol Manual - Smart Dehydrator</title>

    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .device-card {
            border: 2px solid transparent;
            border-radius: 1rem;
            transition: all 0.25s ease-in-out;
        }
        .device-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.5rem 1.2rem rgba(0, 0, 0, 0.08) !important;
        }
        .device-card.is-on {
            border-color: #198754;
            background: linear-gradient(180deg, #ffffff 0%, #f1fbf5 100%);
        }
        .device-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            transition: all 0.3s ease;
        }
        .icon-heater-on {
            background-color: #ffe5d9;
            color: #dc3545;
        }
        .icon-fan-on {
            background-color: #cff4fc;
            color: #0dcaf0;
            animation: spin 2s linear infinite;
        }
        .icon-off {
            background-color: #e9ecef;
            color: #6c757d;
        }
        @keyframes spin {
            100% { transform: rotate(360deg); }
        }
        .status-badge {
            font-size: 0.85rem;
            padding: 0.45em 0.85em;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
            <i class="bi bi-thermometer-sun text-warning"></i>
            Smart Dehydrator
        </a>
        <span class="badge bg-success-subtle text-success border border-success">
            <i class="bi bi-cpu me-1"></i> Mode Kontrol Manual
        </span>
    </div>
</nav>

<main class="container py-4">
    <!-- Header & Kontrol Master (ALL ON / ALL OFF) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1">Kontrol Manual Relay (ESP32)</h4>
                <p class="text-muted mb-0">
                    Relay 2: Heater 1 (GPIO 25) &bull; Relay 3: Heater 2 (GPIO 26) &bull;
                    Relay 4: Fan 1 (GPIO 27) &bull; Relay 5: Fan 2 (GPIO 33)
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-success btn-lg px-4 fw-semibold" id="btn-all-on" onclick="openConfirmModal(1)">
                    <i class="bi bi-power me-1"></i> ALL ON
                </button>
                <button type="button" class="btn btn-danger btn-lg px-4 fw-semibold" id="btn-all-off" onclick="openConfirmModal(0)">
                    <i class="bi bi-slash-circle me-1"></i> ALL OFF
                </button>
            </div>
        </div>
    </div>

    <!-- Daftar Kartu Kontrol Perangkat dari Database ($devices) -->
    <div class="row g-4">
        @forelse ($devices as $device)
            @php
                $deviceType = strtolower($device->device_type ?? 'heater');
                $isHeater = str_contains($deviceType, 'heater');
                $isOn = ($device->status == 1 || strtoupper((string) $device->status) === 'ON');

                $iconClass = $isOn
                    ? ($isHeater ? 'icon-heater-on' : 'icon-fan-on')
                    : 'icon-off';
                $iconSymbol = $isHeater ? 'bi-fire' : 'bi-fan';

                // Ambil nama perangkat & info GPIO/Relay jika tersedia di tabel
                $deviceName = $device->name ?? $device->device_name ?? ucfirst(str_replace('_', ' ', $device->device_type ?? 'Perangkat #' . $device->id));
                $gpioPin = $device->gpio_pin ?? $device->pin ?? null;
                $relayNo = $device->relay_number ?? $device->relay ?? null;
            @endphp

            <div class="col-12 col-md-6 col-xl-3">
                <div class="card shadow-sm h-100 device-card {{ $isOn ? 'is-on' : '' }}"
                     id="card-{{ $device->id }}"
                     data-id="{{ $device->id }}"
                     data-type="{{ $device->device_type }}"
                     data-name="{{ $deviceName }}"
                     data-status="{{ $isOn ? 1 : 0 }}">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="device-icon {{ $iconClass }}" id="icon-{{ $device->id }}">
                                    <i class="bi {{ $iconSymbol }}"></i>
                                </div>
                                <span class="badge rounded-pill status-badge {{ $isOn ? 'bg-success' : 'bg-secondary' }}"
                                      id="badge-{{ $device->id }}">
                                    {{ $isOn ? 'ON' : 'OFF' }}
                                </span>
                            </div>

                            <h5 class="fw-bold mb-1">{{ $deviceName }}</h5>
                            <p class="text-muted small mb-4">
                                @if ($relayNo || $gpioPin)
                                    {{ $relayNo ? 'Relay ' . $relayNo : '' }}
                                    {{ ($relayNo && $gpioPin) ? ' • ' : '' }}
                                    {{ $gpioPin ? 'GPIO ' . $gpioPin : '' }}
                                @else
                                    Tipe: {{ ucfirst($device->device_type ?? '-') }}
                                @endif
                            </p>
                        </div>

                        <div class="d-grid gap-2 d-flex">
                            <button type="button"
                                    class="btn btn-success flex-fill fw-semibold btn-control"
                                    id="btn-on-{{ $device->id }}"
                                    onclick="controlDevice({{ $device->id }}, 1)"
                                    {{ $isOn ? 'disabled' : '' }}>
                                <i class="bi bi-toggle-on me-1"></i> ON
                            </button>
                            <button type="button"
                                    class="btn btn-outline-danger flex-fill fw-semibold btn-control"
                                    id="btn-off-{{ $device->id }}"
                                    onclick="controlDevice({{ $device->id }}, 0)"
                                    {{ !$isOn ? 'disabled' : '' }}>
                                <i class="bi bi-toggle-off me-1"></i> OFF
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning rounded-4 border-0 shadow-sm">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Belum ada data perangkat di database. Silakan isi tabel perangkat terlebih dahulu.
                </div>
            </div>
        @endforelse
    </div>
</main>

<!-- Modal Konfirmasi ALL ON / ALL OFF -->
<div class="modal fade" id="confirmAllModal" tabindex="-1" aria-labelledby="confirmAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="confirmAllModalLabel">Konfirmasi Kontrol Massal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body py-3">
                <p class="mb-0" id="confirmModalText">Apakah Anda yakin?</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary fw-semibold" id="confirmAllBtn">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notifikasi -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="statusToast" class="toast align-items-center text-bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">Status berhasil diperbarui.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Sesuai dengan routes/web.php yang sudah dibuat
    const ENDPOINTS = {
        control: "{{ url('/device') }}",
        allOn: "{{ route('device.allon') }}",
        allOff: "{{ route('device.alloff') }}"
    };

    const confirmModalEl = document.getElementById('confirmAllModal');
    const confirmModal = new bootstrap.Modal(confirmModalEl);
    const toastEl = document.getElementById('statusToast');
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    let pendingAllStatus = null; // 1 = ALL ON, 0 = ALL OFF

    // Tampilkan notifikasi toast
    function showToast(message, type = 'dark') {
        toastEl.className = `toast align-items-center text-bg-${type} border-0`;
        document.getElementById('toastMessage').textContent = message;
        toast.show();
    }

    // Perbarui tampilan kartu perangkat tanpa reload halaman
    function updateDeviceUI(id, status) {
        const isOn = Number(status) === 1 || String(status).toUpperCase() === 'ON';

        const card = document.getElementById(`card-${id}`);
        const icon = document.getElementById(`icon-${id}`);
        const badge = document.getElementById(`badge-${id}`);
        const btnOn = document.getElementById(`btn-on-${id}`);
        const btnOff = document.getElementById(`btn-off-${id}`);

        if (!card) return;

        const deviceType = (card.getAttribute('data-type') || '').toLowerCase();
        const isHeater = deviceType.includes('heater');

        card.setAttribute('data-status', isOn ? '1' : '0');
        card.classList.toggle('is-on', isOn);

        icon.classList.remove('icon-heater-on', 'icon-fan-on', 'icon-off');
        if (isOn) {
            icon.classList.add(isHeater ? 'icon-heater-on' : 'icon-fan-on');
        } else {
            icon.classList.add('icon-off');
        }

        badge.textContent = isOn ? 'ON' : 'OFF';
        badge.classList.remove('bg-success', 'bg-secondary');
        badge.classList.add(isOn ? 'bg-success' : 'bg-secondary');

        btnOn.disabled = isOn;
        btnOff.disabled = !isOn;
    }

    // Kunci tombol sementara saat request AJAX berjalan
    function setCardLoading(id, isLoading) {
        const btnOn = document.getElementById(`btn-on-${id}`);
        const btnOff = document.getElementById(`btn-off-${id}`);
        if (!btnOn || !btnOff) return;

        if (isLoading) {
            btnOn.disabled = true;
            btnOff.disabled = true;
        }
    }

    // Kontrol 1 perangkat via AJAX POST /device/{id}/status (tanpa reload)
    async function controlDevice(id, status) {
        const card = document.getElementById(`card-${id}`);
        const previousStatus = card ? Number(card.getAttribute('data-status')) : 0;
        const deviceName = card ? card.getAttribute('data-name') : `Perangkat #${id}`;

        setCardLoading(id, true);

        try {
            const response = await fetch(`${ENDPOINTS.control}/${id}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ status: status })
            });

            const data = await response.json();

            if (!response.ok || data.success === false) {
                throw new Error(data.message || 'Gagal mengubah status perangkat.');
            }

            updateDeviceUI(id, status);
            showToast(`${deviceName} berhasil diubah ke ${status === 1 ? 'ON' : 'OFF'}.`, 'success');
        } catch (error) {
            console.error(error);
            // Kembalikan state tombol seperti semula jika gagal
            updateDeviceUI(id, previousStatus);
            showToast(error.message || 'Terjadi kesalahan saat menghubungi server.', 'danger');
        }
    }

    // Buka Modal Konfirmasi ALL ON (1) / ALL OFF (0)
    function openConfirmModal(status) {
        pendingAllStatus = status;
        const confirmBtn = document.getElementById('confirmAllBtn');
        const textEl = document.getElementById('confirmModalText');

        if (status === 1) {
            textEl.innerHTML = 'Anda yakin ingin <strong>MENYALAKAN SEMUA</strong> perangkat (Heater 1, Heater 2, Fan 1, dan Fan 2)?';
            confirmBtn.className = 'btn btn-success fw-semibold';
            confirmBtn.textContent = 'Ya, Nyalakan Semua';
        } else {
            textEl.innerHTML = 'Anda yakin ingin <strong>MEMATIKAN SEMUA</strong> perangkat?';
            confirmBtn.className = 'btn btn-danger fw-semibold';
            confirmBtn.textContent = 'Ya, Matikan Semua';
        }

        confirmModal.show();
    }

    // Eksekusi ALL ON / ALL OFF via AJAX tanpa reload
    document.getElementById('confirmAllBtn').addEventListener('click', async function () {
        if (pendingAllStatus === null) return;

        const targetStatus = pendingAllStatus;
        const endpoint = targetStatus === 1 ? ENDPOINTS.allOn : ENDPOINTS.allOff;
        confirmModal.hide();

        const cards = document.querySelectorAll('.device-card');
        const btnAllOn = document.getElementById('btn-all-on');
        const btnAllOff = document.getElementById('btn-all-off');

        btnAllOn.disabled = true;
        btnAllOff.disabled = true;
        cards.forEach(card => setCardLoading(card.getAttribute('data-id'), true));

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (!response.ok || data.success === false) {
                throw new Error(data.message || 'Gagal menjalankan kontrol massal.');
            }

            cards.forEach(card => {
                updateDeviceUI(card.getAttribute('data-id'), targetStatus);
            });

            showToast(`Semua perangkat berhasil diubah ke ${targetStatus === 1 ? 'ON' : 'OFF'}.`, 'success');
        } catch (error) {
            console.error(error);
            // Kembalikan state masing-masing kartu sesuai data-status terakhir jika gagal
            cards.forEach(card => {
                updateDeviceUI(card.getAttribute('data-id'), Number(card.getAttribute('data-status')));
            });
            showToast(error.message || 'Gagal menghubungi server.', 'danger');
        } finally {
            btnAllOn.disabled = false;
            btnAllOff.disabled = false;
            pendingAllStatus = null;
        }
    });
</script>
</body>
</html>