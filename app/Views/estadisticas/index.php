<!-- Include Chart.js (CDNJS with defer) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js" defer></script>

<div class="main-content">
    
    <!-- Top Header & Actions -->
    <div class="top-header" style="justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h1 class="page-title">Reporte de Pagos</h1>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Análisis detallado de transacciones y métodos de pago</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <button onclick="window.print()" class="btn btn-outline" style="background: white;">
                <i class="fa-solid fa-print"></i> Imprimir
            </button>
            <button onclick="alert('Exportando a Excel...')" class="btn btn-outline" style="background: white;">
                <i class="fa-regular fa-file-excel"></i> Exportar
            </button>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="section-card" style="margin-bottom: 24px; padding: 16px;">
        <form method="GET" action="" style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
            
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 0.85rem; font-weight: 500;">Período</label>
                <select name="rango" class="form-control" style="width: 200px;" onchange="this.form.submit()">
                    <option value="hoy" <?= $rango == 'hoy' ? 'selected' : '' ?>>📅 Hoy</option>
                    <option value="ayer" <?= $rango == 'ayer' ? 'selected' : '' ?>>📅 Ayer</option>
                    <option value="semana_actual" <?= $rango == 'semana_actual' ? 'selected' : '' ?>>📅 Esta Semana</option>
                    <option value="mes_actual" <?= $rango == 'mes_actual' ? 'selected' : '' ?>>📅 Este Mes</option>
                    <option value="mes_anterior" <?= $rango == 'mes_anterior' ? 'selected' : '' ?>>📅 Mes Pasado</option>
                    <option value="personalizado" <?= $rango == 'personalizado' ? 'selected' : '' ?>>⚙️ Personalizado</option>
                </select>
            </div>

            <?php if ($rango == 'personalizado'): ?>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 0.85rem; font-weight: 500;">Desde</label>
                <input type="date" name="fecha_inicio" value="<?= $fecha_inicio ?>" class="form-control">
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 0.85rem; font-weight: 500;">Hasta</label>
                <input type="date" name="fecha_fin" value="<?= $fecha_fin ?>" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary" style="height: 38px;">Aplicar</button>
            <?php endif; ?>

        </form>
    </div>

    <!-- KPIs Zone -->
    <div class="dashboard-grid" style="margin-bottom: 24px;">
        <!-- KPI 1: Recaudado Total -->
        <div class="kpi-card">
            <span class="kpi-title">Recaudado Total</span>
            <span class="kpi-value">$<?= number_format($total_amount, 0, ',', '.') ?></span>
            
            <?php if ($variation > 0): ?>
                <div class="kpi-trend trend-up">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                    <span>+<?= number_format($variation, 1) ?>% vs período anterior</span>
                </div>
            <?php elseif ($variation < 0): ?>
                 <div class="kpi-trend trend-down" style="color: var(--danger-color);">
                    <i class="fa-solid fa-arrow-trend-down"></i>
                    <span><?= number_format($variation, 1) ?>% vs período anterior</span>
                </div>
            <?php else: ?>
                <div class="kpi-trend" style="color: var(--text-muted);">
                    <span>Sin variación</span>
                </div>
            <?php endif; ?>
             <div class="tooltip-container">
                 <small style="color: var(--text-muted); display: block; margin-top: 5px;">
                    <i class="fa-regular fa-circle-question"></i> Incluye pagos confirmados
                 </small>
             </div>
        </div>

        <!-- KPI 2: Transacciones -->
        <div class="kpi-card">
            <span class="kpi-title">Transacciones</span>
            <span class="kpi-value"><?= number_format($total_count) ?></span>
            <div class="kpi-trend" style="color: var(--secondary-color);">
                <i class="fa-solid fa-receipt"></i>
                <span>Pagos registrados</span>
            </div>
        </div>
    </div>

    <!-- Charts & Table -->
    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 24px; margin-bottom: 24px;">
        
        <!-- Bar Chart -->
        <div class="section-card" style="margin-bottom: 0;">
            <div class="section-header">
                <h3 class="section-title">Monto por Método de Pago</h3>
            </div>
            <div style="position: relative; height: 300px; width: 100%;">
                <?php if ($total_amount > 0): ?>
                    <canvas id="barChart"></canvas>
                <?php else: ?>
                    <div style="display: flex; justify-content: center; align-items: center; height: 100%; color: var(--text-muted);">
                        No hay datos para mostrar
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Doughnut Chart -->
        <div class="section-card" style="margin-bottom: 0;">
            <div class="section-header">
                <h3 class="section-title">Participación</h3>
            </div>
            <div style="position: relative; height: 300px; width: 100%; display: flex; justify-content: center;">
                 <?php if ($total_amount > 0): ?>
                    <canvas id="doughnutChart"></canvas>
                <?php else: ?>
                    <div style="display: flex; justify-content: center; align-items: center; height: 100%; color: var(--text-muted);">
                        No hay datos
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Drill-down Table : List of Methods -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title">Detalle por Método de Pago</h3>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Método</th>
                        <th>Transacciones</th>
                        <th>Monto Total</th>
                        <th>Participación</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($stats)): ?>
                        <tr><td colspan="5" class="text-center">No se encontraron pagos en este período.</td></tr>
                    <?php else: ?>
                        <?php foreach ($stats as $stat): 
                            $percent = ($total_amount > 0) ? ($stat['total_monto'] / $total_amount) * 100 : 0;
                        ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 32px; height: 32px; background: #f0f5ff; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--primary-color);">
                                        <i class="fa-solid fa-wallet"></i>
                                    </div>
                                    <span style="font-weight: 500;"><?= ucfirst($stat['nombre_metodo']) ?></span>
                                </div>
                            </td>
                            <td><?= $stat['total_pagos'] ?></td>
                            <td style="font-weight: 600;">$<?= number_format($stat['total_monto'], 0, ',', '.') ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div style="width: 100px; height: 6px; background: #eee; border-radius: 3px; overflow: hidden;">
                                        <div style="width: <?= $percent ?>%; height: 100%; background: var(--primary-color);"></div>
                                    </div>
                                    <span style="font-size: 0.85rem;"><?= number_format($percent, 1) ?>%</span>
                                </div>
                            </td>
                            <td>
                                <a href="?rango=<?= $rango ?>&fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>&method_id=<?= $stat['id_metodo'] ?>" class="btn btn-sm btn-outline">
                                    Ver Detalle <i class="fa-solid fa-chevron-right" style="margin-left: 5px;"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Drill-down Details Section -->
    <?php if ($selected_method_id && $method_details): ?>
    <div id="detalle-metodo" class="section-card" style="margin-top: 24px; border: 2px solid var(--primary-color);">
        <div class="section-header" style="background: #f8faff; margin: -24px -24px 24px -24px; padding: 16px 24px; border-bottom: 1px solid #eee;">
            <h3 class="section-title" style="color: var(--primary-color);">
                <i class="fa-solid fa-list-ul"></i> Detalle de Transacciones: 
                <span style="font-weight: 400; color: var(--text-color);">
                     <?= $stats[array_search($selected_method_id, array_column($stats, 'id_metodo'))]['nombre_metodo'] ?? 'Método' ?>
                </span>
            </h3>
            <a href="?rango=<?= $rango ?>&fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>" class="btn btn-sm btn-outline" style="border: none;">
                <i class="fa-solid fa-xmark"></i> Cerrar
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Factura</th>
                        <th>Cliente</th>
                        <th>Usuario</th>
                        <th class="text-right">Monto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($method_details)): ?>
                        <tr><td colspan="5" class="text-center">No hay transacciones para este método en el período seleccionado.</td></tr>
                    <?php else: ?>
                        <?php foreach ($method_details as $pago): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($pago['fecha_pago'])) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/facturas/ver?id=<?= $pago['id_factura'] ?>" style="color: var(--primary-color);">
                                    <?= $pago['numero_factura'] ?>
                                </a>
                            </td>
                            <td><?= $pago['nombre_cliente'] ?></td>
                            <td><?= $pago['nombre_usuario'] ?></td>
                            <td class="text-right" style="font-weight: 600;">$<?= number_format($pago['monto'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        // Scroll to detail view on load
        document.getElementById('detalle-metodo').scrollIntoView({ behavior: 'smooth' });
    </script>
    <?php endif; ?>

</div>

<!-- Charts Configuration -->
<?php
    // Prepare Data for JS
    $labels = [];
    $data_amounts = [];
    $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'];
    
    foreach($stats as $s) {
        $labels[] = ucfirst($s['nombre_metodo']);
        $data_amounts[] = $s['total_monto'];
    }
?>
<script>
    const ctxBar = document.getElementById('barChart');
    if (ctxBar) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Monto Recaudado',
                    data: <?= json_encode($data_amounts) ?>,
                    backgroundColor: 'rgba(78, 115, 223, 0.7)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    const ctxDoughnut = document.getElementById('doughnutChart');
    if (ctxDoughnut) {
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    data: <?= json_encode($data_amounts) ?>,
                    backgroundColor: <?= json_encode($colors) ?>,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right' }
                },
                cutout: '70%'
            }
        });
    }
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>