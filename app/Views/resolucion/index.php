<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resolución | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Resolución DIAN</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Configura la numeración autorizada</p>
            </div>
            <div style="margin-left: auto;">
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div style="max-width: 800px; margin: 0 auto;">

            <!-- Warning Alert -->
            <div
                style="background-color: #fff8c5; color: #5a3e16; padding: 16px; border-radius: 8px; border: 1px solid #d4a72c; margin-bottom: 24px; display: flex; align-items: start; gap: 12px;">
                <i class="fa-solid fa-triangle-exclamation" style="margin-top: 3px;"></i>
                <div>
                    <strong style="display: block; margin-bottom: 4px;">Información Crítica</strong>
                    ⚠️ Esta información debe coincidir exactamente con la resolución autorizada por la DIAN del titular
                    del sistema.
                </div>
            </div>

            <!-- DIAN Status Badge -->
            <div class="section-card"
                style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <h3 style="margin: 0; font-size: 1.1rem;">Estado de Conexión DIAN</h3>
                    <p style="margin: 4px 0 0 0; color: var(--text-muted); font-size: 0.9rem;">Verificación automática
                        de configuración</p>
                </div>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <button type="button" class="btn btn-outline" id="btnCheckDian" style="font-size: 0.85rem;">
                        <i class="fa-solid fa-bolt"></i> Probar Conexión
                    </button>
                    <?php if ($dian_status === 'ACTIVE'): ?>
                        <span class="badge"
                            style="background-color: #dafbe1; color: #1a7f37; border: 1px solid #2da44e; padding: 8px 16px; font-size: 0.95rem;">
                            <i class="fa-solid fa-circle-check"></i> Conectado - Resolución Activa
                        </span>
                    <?php else: ?>
                        <span class="badge"
                            style="background-color: #fff8c5; color: #9a6700; border: 1px solid #d4a72c; padding: 8px 16px; font-size: 0.95rem;">
                            <i class="fa-solid fa-clock"></i> Pendiente de configuración DIAN
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="section-card">
                <h3 class="section-title"><i class="fa-solid fa-file-contract"></i> Datos de Resolución</h3>

                <form method="POST" action="<?= BASE_URL ?>/resolucion/guardar">
                    <?php $disabled = $puede_editar ? '' : 'disabled'; ?>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <!-- Auto-filled Titular Name -->
                        <div class="form-group" style="grid-column: span 2;">
                            <label>Titular del Sistema / Responsable (Automático)</label>
                            <input type="text" value="<?= htmlspecialchars($titular) ?>" readonly
                                style="background-color: #f5f6f8; cursor: not-allowed; font-weight: bold; color: var(--text-color);">
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label>Número de Resolución</label>
                            <input type="text" name="numero_resolucion" required <?= $disabled ?>
                                value="<?= $resolucion['numero_resolucion'] ?? '' ?>" placeholder="Ej. 18760000001">
                        </div>

                        <div class="form-group">
                            <label>Prefijo</label>
                            <input type="text" name="prefijo" required <?= $disabled ?>
                                value="<?= $resolucion['prefijo'] ?? '' ?>" placeholder="Ej. FE">
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label>Clave Técnica DIAN <span style="color: red;">*</span> <i class="fa-solid fa-circle-question" title="Código largo que figura en el formulario 1876"></i></label>
                            <div style="position: relative;">
                                <input type="password" id="clave_tecnica" name="clave_tecnica" required <?= $disabled ?>
                                    value="<?= $resolucion['clave_tecnica'] ?? '' ?>" 
                                    placeholder="Copie y pegue la clave técnica larga aquí"
                                    style="padding-right: 40px;">
                                <i class="fa-solid fa-eye" id="toggleKey" 
                                    style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6c757d;"></i>
                            </div>
                            <small style="color: #6c757d;">Información cifrada. Requerida para firmar documentos.</small>
                        </div>
                    
                        <script>
                            document.getElementById('toggleKey').addEventListener('click', function() {
                                const input = document.getElementById('clave_tecnica');
                                if (input.type === 'password') {
                                    input.type = 'text';
                                    this.classList.remove('fa-eye');
                                    this.classList.add('fa-eye-slash');
                                } else {
                                    input.type = 'password';
                                    this.classList.remove('fa-eye-slash');
                                    this.classList.add('fa-eye');
                                }
                            });
                        </script>

                        <div class="form-group">
                            <label>Consecutivo Actual</label>
                            <input type="number" name="consecutivo_actual" required <?= $disabled ?>
                                value="<?= $resolucion['consecutivo_actual'] ?? '' ?>">
                        </div>

                        <div class="form-group">
                            <label>Rango Inicial</label>
                            <input type="number" name="consecutivo_inicial" required <?= $disabled ?>
                                value="<?= $resolucion['consecutivo_inicial'] ?? '' ?>">
                        </div>

                        <div class="form-group">
                            <label>Rango Final</label>
                            <input type="number" name="consecutivo_final" required <?= $disabled ?>
                                value="<?= $resolucion['consecutivo_final'] ?? '' ?>">
                        </div>

                        <div class="form-group">
                            <label>Fecha Resolución</label>
                            <input type="date" name="fecha_resolucion" required <?= $disabled ?>
                                value="<?= $resolucion['fecha_resolucion'] ?? '' ?>">
                        </div>

                        <div class="form-group">
                            <label>Fecha Vencimiento</label>
                            <input type="date" name="fecha_vencimiento" required <?= $disabled ?>
                                value="<?= $resolucion['fecha_vencimiento'] ?? '' ?>">
                        </div>
                    </div>

                    <?php if ($puede_editar): ?>
                        <div style="margin-top: 25px; text-align: right;">
                            <button class="btn btn-primary" type="submit">
                                <i class="fa-solid fa-save"></i> Guardar Configuración
                            </button>
                        </div>
                    <?php else: ?>
                        <div
                            style="margin-top: 25px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px dashed #dee2e6; color: #6c757d; font-size: 0.9rem;">
                            <i class="fa-solid fa-lock"></i> <strong>Configuración Protegida</strong><br>
                            Para actualizar la Resolución de Facturación, debe solicitarlo al administrador del sistema
                            entregando su formato DIAN 1876 vigente.
                        </div>
                    <?php endif; ?>

                </form>
            </div>
        </div>

    </div>

    <!-- Verification Modal -->
    <div id="dianModal"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div
            style="background: white; padding: 25px; border-radius: 12px; max-width: 500px; width: 90%; box-shadow: 0 4px 20px rgba(0,0,0,0.2);">
            <div style="text-align: center; margin-bottom: 20px;">
                <div
                    style="width: 60px; height: 60px; background: #e6fffa; color: #047857; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 24px;">
                    <i class="fa-solid fa-shield-check"></i>
                </div>
                <h3 style="margin: 0; color: #1a1f36;">Conexión Verificada</h3>
                <p style="margin: 5px 0 0; color: #6b7280; font-size: 0.9rem;">Respuesta oficial del servidor DIAN</p>
            </div>

            <div
                style="background: #f9fafb; padding: 15px; border-radius: 8px; border: 1px solid #e5e7eb; font-family: monospace; font-size: 0.85rem; color: #374151; margin-bottom: 20px;">
                <div style="margin-bottom: 8px;"><strong>📡 Servidor:</strong> <span id="modalServer">...</span></div>
                <div style="margin-bottom: 8px;"><strong>⏱️ Latencia:</strong> <span id="modalLatency">...</span></div>
                <div style="margin-bottom: 8px;"><strong>📅 Fecha Remota:</strong> <span id="modalDate">...</span></div>
                <div style="margin-bottom: 8px;"><strong>🔢 Código Estado:</strong> <span id="modalCode">...</span>
                </div>
                <div style="word-break: break-all;"><strong>🔗 Endpoint:</strong> <a href="#" id="modalLink"
                        target="_blank" style="color: #2563eb; text-decoration: underline;">Abrir en navegador</a></div>
            </div>

            <p style="font-size: 0.85rem; color: #6b7280; text-align: center; margin-bottom: 20px; line-height: 1.5;">
                <i class="fa-solid fa-circle-info"></i> <strong>¿Cómo verificar que es real?</strong><br>
                Los datos anteriores (Servidor y Fecha) son enviados directamente por la DIAN. Puedes hacer clic en el
                enlace para visitar el servicio web oficial y comprobar el certificado SSL (candado) en tu navegador.
            </p>

            <button onclick="document.getElementById('dianModal').style.display = 'none'" class="btn btn-primary"
                style="width: 100%;">Entendido</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnCheck = document.getElementById('btnCheckDian');
            const modal = document.getElementById('dianModal');

            if (btnCheck) {
                btnCheck.addEventListener('click', function () {
                    const originalText = btnCheck.innerHTML;
                    btnCheck.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Conectando...';
                    btnCheck.disabled = true;

                    fetch('<?= BASE_URL ?>/api/dian/check')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Populate Modal
                                document.getElementById('modalServer').textContent = data.details.Servidor;
                                document.getElementById('modalLatency').textContent = data.details.Latencia;
                                document.getElementById('modalDate').textContent = data.details['Fecha Remota'];
                                document.getElementById('modalCode').textContent = data.details.Code;

                                const link = document.getElementById('modalLink');
                                link.href = 'https://' + data.details.URL;
                                link.textContent = 'https://' + data.details.URL;

                                // Show Modal
                                modal.style.display = 'flex';
                            } else {
                                alert('❌ ' + data.message);
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            alert('❌ Error de comunicación con el servidor');
                        })
                        .finally(() => {
                            btnCheck.innerHTML = originalText;
                            btnCheck.disabled = false;
                        });
                });
            }

            // Close modal on outside click
            modal.addEventListener('click', function (e) {
                if (e.target === modal) modal.style.display = 'none';
            });
        });
    </script>
</body>

</html>