<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Panel de Estadísticas</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Visión general del rendimiento financiero</p>
            </div>
            <div style="margin-left: auto; display: flex; align-items: center; gap: 15px;">
                <!-- Date Filter -->
                <form method="GET" action="<?= BASE_URL ?>/estadisticas"
                    style="display: flex; gap: 8px; align-items: center; background: white; padding: 4px 8px; border-radius: 8px; border: 1px solid #dfe1e5; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; gap: 5px;">
                        <span style="font-size: 0.8rem; color: #5f6368; font-weight: 500;">Desde</span>
                        <input type="date" name="start_date"
                            style="border: 1px solid #dadce0; border-radius: 4px; padding: 4px 6px; font-size: 0.85rem; color: #3c4043; font-family: 'Inter', sans-serif;"
                            value="<?= $_GET['start_date'] ?? '' ?>">
                    </div>
                    <div style="display: flex; align-items: center; gap: 5px;">
                        <span style="font-size: 0.8rem; color: #5f6368; font-weight: 500;">Hasta</span>
                        <input type="date" name="end_date"
                            style="border: 1px solid #dadce0; border-radius: 4px; padding: 4px 6px; font-size: 0.85rem; color: #3c4043; font-family: 'Inter', sans-serif;"
                            value="<?= $_GET['end_date'] ?? '' ?>">
                    </div>
                    <button type="submit" class="btn btn-sm"
                        style="background: #f1f3f4; border: 1px solid transparent; color: #3c4043; padding: 4px 10px; border-radius: 4px; cursor: pointer; transition: all 0.2s;"
                        title="Filtrar">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                    <?php if (isset($_GET['start_date']) || isset($_GET['end_date'])): ?>
                        <a href="<?= BASE_URL ?>/estadisticas"
                            style="color: #ea4335; font-size: 0.9rem; padding: 4px; text-decoration: none;"
                            title="Limpiar Filtros">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </a>
                    <?php endif; ?>
                </form>

                <button onclick="openExportModal()" class="btn btn-primary"
                    style="display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-file-pdf"></i> Exportar
                </button>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <!-- ZONE A: Key Metrics (KPIs) -->
        <div class="kpi-container" style="margin-bottom: var(--spacing-xl);">
            <div class="kpi-card">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <span class="kpi-title">Ingresos Totales</span>
                        <span class="kpi-value">$<?= number_format($data['total_general'], 0, ',', '.') ?></span>
                    </div>
                    <div
                        style="width: 40px; height: 40px; background: #e6f7ff; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #1890ff;">
                        <i class="fa-solid fa-sack-dollar fa-lg"></i>
                    </div>
                </div>
                <div class="kpi-trend trend-up" style="margin-top: 15px;">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                    <span>Acumulado histórico</span>
                </div>
            </div>

            <div class="kpi-card">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <span class="kpi-title">Transacciones</span>
                        <span class="kpi-value"><?= number_format($data['count_general']) ?></span>
                    </div>
                    <div
                        style="width: 40px; height: 40px; background: #f6ffed; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #52c41a;">
                        <i class="fa-solid fa-receipt fa-lg"></i>
                    </div>
                </div>
                <div class="kpi-trend" style="margin-top: 15px; color: var(--text-muted);">
                    <i class="fa-regular fa-calendar-check"></i>
                    <span>Pagos registrados</span>
                </div>
            </div>

            <div class="kpi-card">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <span class="kpi-title">Ticket Promedio</span>
                        <?php
                        $ticket_promedio = $data['count_general'] > 0 ? $data['total_general'] / $data['count_general'] : 0;
                        ?>
                        <span class="kpi-value">$<?= number_format($ticket_promedio, 0, ',', '.') ?></span>
                    </div>
                    <div
                        style="width: 40px; height: 40px; background: #fff7e6; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #faad14;">
                        <i class="fa-solid fa-calculator fa-lg"></i>
                    </div>
                </div>
                <div class="kpi-trend" style="margin-top: 15px; color: var(--text-muted);">
                    <span>Promedio por transacción</span>
                </div>
            </div>
        </div>

        <!-- ZONE B: Charts Section -->
        <div
            style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--spacing-xl); margin-bottom: var(--spacing-xl);">

            <!-- Evolution Chart -->
            <div class="section-card" style="margin: 0;">
                <h3 class="section-title" style="margin-bottom: var(--spacing-lg);">Evolución de Ventas (Últimos 12
                    Meses)</h3>
                <div style="position: relative; height: 300px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <!-- Distribution Chart -->
            <div class="section-card" style="margin: 0;">
                <h3 class="section-title" style="margin-bottom: var(--spacing-lg);">Distribución por Método</h3>
                <div style="position: relative; height: 300px;">
                    <canvas id="methodsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- ZONE C: Monthly Statistics History -->
        <?php if (!empty($data['monthly_stats'])): ?>
            <div class="section-card" style="margin-bottom: var(--spacing-xl);">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--spacing-lg);">
                    <h3 class="section-title">Histórico Mensual</h3>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Mes</th>
                                <th>Facturas</th>
                                <th>Subtotal</th>
                                <th>Impuestos</th>
                                <th>Total Facturado</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $meses = [
                                1 => 'Enero',
                                2 => 'Febrero',
                                3 => 'Marzo',
                                4 => 'Abril',
                                5 => 'Mayo',
                                6 => 'Junio',
                                7 => 'Julio',
                                8 => 'Agosto',
                                9 => 'Septiembre',
                                10 => 'Octubre',
                                11 => 'Noviembre',
                                12 => 'Diciembre'
                            ];
                            foreach ($data['monthly_stats'] as $stat):
                                ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div
                                                style="width: 36px; height: 36px; background: #f0f5ff; color: var(--primary-color); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fa-regular fa-calendar"></i>
                                            </div>
                                            <div>
                                                <div style="font-weight: 500;"><?= $meses[$stat['mes']] ?>         <?= $stat['anio'] ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= $stat['total_facturas'] ?></td>
                                    <td style="color: var(--text-muted);">
                                        $<?= number_format($stat['subtotal_sin_impuestos'], 0, ',', '.') ?></td>
                                    <td style="color: #faad14;">$<?= number_format($stat['total_impuestos'], 0, ',', '.') ?>
                                    </td>
                                    <td style="font-weight: 600;">$<?= number_format($stat['total_ventas'], 0, ',', '.') ?></td>
                                    <td><span class="status-badge status-pagada">Cerrado</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- ZONE D: Payment Method Breakdown -->
        <div class="section-card">
            <h3 class="section-title" style="margin-bottom: var(--spacing-lg);">Detalle por Método de Pago</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Método de Pago</th>
                            <th>Transacciones</th>
                            <th>Monto Total</th>
                            <th>Participación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['stats'])): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                    No hay datos registrados.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data['stats'] as $index => $stat): ?>
                                <?php
                                $porcentaje = ($data['total_general'] > 0) ? ($stat['total_monto'] / $data['total_general']) * 100 : 0;
                                ?>
                                <tr class="method-row"
                                    onclick="showMethodDetails(<?= $stat['id_metodo'] ?>, '<?= htmlspecialchars($stat['nombre_metodo']) ?>')">
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div
                                                style="width: 36px; height: 36px; background: #f9f9f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <?php
                                                $metodo = strtolower($stat['nombre_metodo']);
                                                $icon = 'fa-wallet';
                                                $color = '#595959';

                                                if (strpos($metodo, 'efectivo') !== false) {
                                                    $icon = 'fa-money-bill-1';
                                                    $color = '#389e0d';
                                                } elseif (strpos($metodo, 'tarjeta') !== false) {
                                                    $icon = 'fa-credit-card';
                                                    $color = '#096dd9';
                                                } elseif (strpos($metodo, 'transferencia') !== false) {
                                                    $icon = 'fa-building-columns';
                                                    $color = '#d46b08';
                                                }
                                                ?>
                                                <i class="fa-solid <?= $icon ?>" style="color: <?= $color ?>;"></i>
                                            </div>
                                            <span
                                                style="font-weight: 500;"><?= htmlspecialchars($stat['nombre_metodo']) ?></span>
                                        </div>
                                    </td>
                                    <td><?= $stat['total_pagos'] ?></td>
                                    <td style="font-weight: 600;">$<?= number_format($stat['total_monto'], 0, ',', '.') ?></td>
                                    <td style="width: 200px;">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div
                                                style="flex: 1; height: 6px; background: #f0f0f0; border-radius: 3px; overflow: hidden;">
                                                <div
                                                    style="width: <?= $porcentaje ?>%; height: 100%; background: var(--primary-color);">
                                                </div>
                                            </div>
                                            <span
                                                style="font-size: 0.85rem; color: var(--text-muted); min-width: 45px;"><?= number_format($porcentaje, 1) ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Chart Configuration -->
    <script>
        // Data Preparation
        <?php
        // Prepare Monthly Data (Reverse order for chart: Oldest -> Newest)
        $chart_labels = [];
        $chart_data = [];
        $reversed_stats = array_reverse($data['monthly_stats']);

        foreach ($reversed_stats as $stat) {
            $mes_nombre = substr($meses[$stat['mes']], 0, 3); // Ene, Feb, etc.
            $chart_labels[] = $mes_nombre . ' ' . $stat['anio'];
            $chart_data[] = $stat['total_ventas'];
        }

        // Prepare Method Data
        $method_labels = [];
        $method_data = [];
        foreach ($data['stats'] as $stat) {
            $method_labels[] = $stat['nombre_metodo'];
            $method_data[] = $stat['total_monto'];
        }
        ?>

        // Line Chart: Evolution
        const ctxSales = document.getElementById('salesChart').getContext('2d');
        new Chart(ctxSales, {
            type: 'line',
            data: {
                labels: <?= json_encode($chart_labels) ?>,
                datasets: [{
                    label: 'Ventas Totales',
                    data: <?= json_encode($chart_data) ?>,
                    borderColor: '#2657fb', // Primary Brand Color
                    backgroundColor: 'rgba(38, 87, 251, 0.1)',
                    borderWidth: 2,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#2657fb',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(255, 255, 255, 0.9)',
                        titleColor: '#333',
                        bodyColor: '#666',
                        borderColor: '#ddd',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: function (context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP' }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [2, 4], color: '#f0f0f0' },
                        ticks: {
                            callback: function (value) {
                                if (value >= 1000000) return '$' + (value / 1000000).toFixed(1) + 'M';
                                if (value >= 1000) return '$' + (value / 1000).toFixed(0) + 'k';
                                return '$' + value;
                            },
                            font: { family: 'Inter', size: 11 }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', size: 11 } }
                    }
                }
            }
        });

        // Doughnut Chart: Distribution
        const ctxMethods = document.getElementById('methodsChart').getContext('2d');
        new Chart(ctxMethods, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($method_labels) ?>,
                datasets: [{
                    data: <?= json_encode($method_data) ?>,
                    backgroundColor: [
                        '#2657fb', // Primary
                        '#52c41a', // Success
                        '#faad14', // Warning
                        '#1890ff', // Info
                        '#eb2f96'  // Pink
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, boxWidth: 8, font: { family: 'Inter', size: 11 } }
                    }
                },
                cutout: '75%'
            }
        });
    </script>

    <!-- Modal for Export/Email -->
    <div id="exportModal" class="modal-overlay" style="display: none;">
        <div class="modal-content" style="max-width: 500px;">
            <div class="modal-header">
                <h3 class="modal-title">Exportar Reporte</h3>
                <button type="button" class="close-modal" onclick="closeExportModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p style="margin-bottom: 20px; color: var(--text-muted);">Selecciona una opción para generar el reporte
                    PDF.</p>

                <!-- Option 1: Direct Download -->
                <div style="margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid #f0f0f0;">
                    <button onclick="downloadPDF()" class="btn btn-primary"
                        style="width: 100%; display: flex; justify-content: center; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-download"></i> Descargar PDF Ahora
                    </button>
                </div>

                <!-- Option 2: Email -->
                <div>
                    <label style="display: block; margin-bottom: 10px; font-weight: 500;">Enviar por Correo a
                        Usuario:</label>
                    <div style="display: flex; gap: 10px;">
                        <select id="userSelect" class="form-control" style="flex: 1;">
                            <option value="">Cargando usuarios...</option>
                        </select>
                        <button onclick="sendEmail()" class="btn btn-secondary" id="btnSendEmail">
                            <i class="fa-solid fa-paper-plane"></i> Enviar
                        </button>
                    </div>
                    <p id="emailStatus" style="margin-top: 10px; font-size: 0.9rem;"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Styles -->
    <style>
        .form-control {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            width: 100%;
            font-family: 'Inter', sans-serif;
        }
    </style>

    <script>
        // Export Modal Functions
        function openExportModal() {
            document.getElementById('exportModal').style.display = 'flex';
            loadUsers();
        }

        function closeExportModal() {
            document.getElementById('exportModal').style.display = 'none';
            document.getElementById('emailStatus').textContent = '';
        }

        function loadUsers() {
            const select = document.getElementById('userSelect');
            // Only load if empty or placeholder
            if (select.options.length > 1) return;

            fetch('<?= BASE_URL ?>/reporte/users')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        select.innerHTML = '<option value="">Seleccione un usuario...</option>';
                        data.data.forEach(user => {
                            const opt = document.createElement('option');
                            opt.value = user.id_usuario;
                            opt.textContent = `${user.nombre_usuario} (${user.email})`;
                            select.appendChild(opt);
                        });
                    } else {
                        select.innerHTML = '<option>Error al cargar usuarios</option>';
                    }
                })
                .catch(err => {
                    console.error(err);
                    select.innerHTML = '<option>Error de conexión</option>';
                });
        }

        function getFilterParams() {
            const urlParams = new URLSearchParams(window.location.search);
            return `start_date=${urlParams.get('start_date') || ''}&end_date=${urlParams.get('end_date') || ''}`;
        }

        function downloadPDF() {
            const params = getFilterParams();
            window.location.href = `<?= BASE_URL ?>/reporte/pdf?mode=download&${params}`;
        }

        function sendEmail() {
            const userId = document.getElementById('userSelect').value;
            const status = document.getElementById('emailStatus');
            const btn = document.getElementById('btnSendEmail');

            if (!userId) {
                status.textContent = 'Por favor selecciona un usuario.';
                status.style.color = 'red';
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enviando...';
            status.textContent = '';

            const params = getFilterParams();

            fetch(`<?= BASE_URL ?>/reporte/pdf?mode=email&user_id=${userId}&${params}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        status.textContent = data.message;
                        status.style.color = 'green';
                    } else {
                        status.textContent = 'Error: ' + data.message;
                        status.style.color = 'red';
                    }
                })
                .catch(err => {
                    status.textContent = 'Error de conexión.';
                    status.style.color = 'red';
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Enviar';
                });
        }
    </script>
    <div id="methodDetailsModal" class="modal-overlay" style="display: none;">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h3 class="modal-title">Detalle de Transacciones - <span id="modalMethodName"></span></h3>
                <button type="button" class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>N° Factura</th>
                                <th>Cliente</th>
                                <th>Monto</th>
                            </tr>
                        </thead>
                        <tbody id="modalTableBody">
                            <!-- Content will be loaded dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- Modal Styles -->
    <style>
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: #fff;
            border-radius: 12px;
            width: 90%;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            animation: slideIn 0.3s ease-out;
        }

        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
            color: var(--text-color);
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #999;
            transition: color 0.2s;
        }

        .close-modal:hover {
            color: #333;
        }

        .modal-body {
            padding: 24px;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #f0f0f0;
            display: flex;
            justify-content: flex-end;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Make rows clickable */
        .method-row {
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .method-row:hover {
            background-color: #f7f9fc;
        }
    </style>

    <script>
        // Modal Functions
        function showMethodDetails(id, name) {
            const modal = document.getElementById('methodDetailsModal');
            document.getElementById('modalMethodName').textContent = name;
            const tbody = document.getElementById('modalTableBody');
            tbody.innerHTML = '<tr><td colspan="4" style="text-align: center;"><i class="fa-solid fa-spinner fa-spin"></i> Cargando datos...</td></tr>';

            modal.style.display = 'flex';

            // Get current URL params for filters
            const urlParams = new URLSearchParams(window.location.search);
            const startDate = urlParams.get('start_date') || '';
            const endDate = urlParams.get('end_date') || '';

            // Fetch data
            fetch(`<?= BASE_URL ?>/reporte/detalle_metodo?id=${id}&start_date=${startDate}&end_date=${endDate}`)
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        renderTable(result.data);
                    } else {
                        tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; color: red;">Error al cargar datos</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; color: red;">Error de conexión</td></tr>';
                });
        }

        function renderTable(data) {
            const tbody = document.getElementById('modalTableBody');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; color: var(--text-muted);">No se encontraron transacciones en este periodo.</td></tr>';
                return;
            }

            const formatter = new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 });

            data.forEach(item => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${item.fecha_pago}</td>
                    <td><span style="font-weight: 500;">${item.numero_factura || 'N/A'}</span></td>
                    <td>${item.nombre_cliente || 'Cliente General'}</td>
                    <td style="font-weight: 600;">${formatter.format(item.monto)}</td>
                `;
                tbody.appendChild(tr);
            });
        }

        function closeModal() {
            document.getElementById('methodDetailsModal').style.display = 'none';
        }

        // Close on click outside
        window.onclick = function (event) {
            const modal = document.getElementById('methodDetailsModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>

</html>