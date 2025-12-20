<div class="user-dropdown" style="position: relative; cursor: pointer;" onclick="toggleUserMenu()">
    <!-- Trigger -->
    <div style="display: flex; align-items: center; gap: 8px; padding: 4px; border-radius: 50%; transition: background 0.2s;"
        onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='transparent'">
        <div
            style="width: 32px; height: 32px; border-radius: 50%; overflow: hidden; background: #e0e0e0; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd;">
            <?php if (!empty($_SESSION['avatar'])): ?>
                <img class="header-avatar-img" src="<?= BASE_URL ?>/public/uploads/avatars/<?= $_SESSION['avatar'] ?>"
                    style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
                <span class="header-avatar-text"
                    style="font-weight: 600; color: #555; font-size: 14px;"><?= strtoupper(substr($_SESSION['nombre_usuario'] ?? 'U', 0, 1)) ?></span>
            <?php endif; ?>
        </div>
        <i class="fa-solid fa-chevron-down" style="font-size: 0.75rem; color: #666;"></i>
    </div>

    <!-- Dropdown (Mini Profile Card) -->
    <div id="userMenuDropdown"
        style="display: none; position: absolute; top: 110%; right: 0; background: #292a2d; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.3); width: 280px; z-index: 1000; overflow: hidden; animation: fadeIn 0.1s ease-out; color: #e8eaed; font-family: 'Roboto', sans-serif; cursor: default;">

        <!-- Header / Avatar Section -->
        <div style="padding: 24px 20px; text-align: center; border-bottom: 1px solid #3c4043;">

            <!-- Editable Avatar Wrapper -->
            <div style="position: relative; width: 80px; height: 80px; margin: 0 auto 12px;">
                <label for="menuAvatarUpload" style="cursor: pointer; display: block; width: 100%; height: 100%;">
                    <div class="menu-avatar-circle"
                        style="width: 100%; height: 100%; border-radius: 50%; overflow: hidden; border: 2px solid #5f6368; position: relative;">
                        <?php if (!empty($_SESSION['avatar'])): ?>
                            <img id="menuAvatarPreview"
                                src="<?= BASE_URL ?>/public/uploads/avatars/<?= $_SESSION['avatar'] ?>"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div id="menuAvatarPlaceholder"
                                style="width: 100%; height: 100%; background: #8e24aa; color: white; display: flex; align-items: center; justify-content: center; font-size: 28px;">
                                <?= strtoupper(substr($_SESSION['nombre_usuario'] ?? 'U', 0, 1)) ?>
                            </div>
                            <img id="menuAvatarPreview" src=""
                                style="width: 100%; height: 100%; object-fit: cover; display: none;">
                        <?php endif; ?>

                        <!-- Hover Overlay -->
                        <div class="avatar-hover-overlay"
                            style="position: absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.2s;">
                            <i class="fa-solid fa-camera" style="color: white; font-size: 1.2rem;"></i>
                        </div>
                    </div>
                </label>
                <input type="file" id="menuAvatarUpload" style="display: none;" accept="image/*"
                    onchange="uploadAvatarInline(this)">

                <!-- Quick Camera Badge (Always visible nicely) -->
                <div
                    style="position: absolute; bottom: 0; right: 0; background: #3c4043; width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #292a2d; pointer-events: none;">
                    <i class="fa-solid fa-camera" style="font-size: 10px; color: #e8eaed;"></i>
                </div>
            </div>

            <div style="font-size: 1.1rem; font-weight: 500; color: #e8eaed; margin-bottom: 2px;">
                <?= htmlspecialchars($_SESSION['nombre_usuario'] ?? 'Usuario') ?></div>
            <div style="font-size: 0.85rem; color: #9aa0a6;"><?= htmlspecialchars($_SESSION['email'] ?? '') ?></div>
        </div>

        <!-- Footer / Logout -->
        <div style="padding: 8px 0;">
            <form method="post" action="<?= BASE_URL ?>/logout" style="margin: 0;">
                <button type="submit"
                    style="width: 100%; text-align: left; padding: 12px 24px; background: none; border: none; font-size: 0.9rem; color: #e8eaed; cursor: pointer; display: flex; align-items: center; gap: 15px; transition: background 0.2s;"
                    onmouseover="this.style.background='#3c4043'" onmouseout="this.style.background='transparent'">
                    <i class="fa-solid fa-right-from-bracket" style="color: #9aa0a6;"></i>
                    <span>Cerrar sesión</span>
                </button>
            </form>
        </div>

    </div>
</div>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .menu-avatar-circle:hover .avatar-hover-overlay {
        opacity: 1 !important;
    }
</style>

<script>
    function toggleUserMenu() {
        // Prevent toggling if clicking inside the menu (except close logic if needed)
        // But main onclick is on wrapper. Stop prop on dropdown?
        const menu = document.getElementById('userMenuDropdown');
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }

    // Stop propagation when clicking inside the dropdown (so it doesn't close immediately)
    document.getElementById('userMenuDropdown').addEventListener('click', function (e) {
        e.stopPropagation();
    });

    window.addEventListener('click', function (e) {
        const dropdown = document.querySelector('.user-dropdown');
        // If click is outside the dropdown wrapper
        if (!dropdown || !dropdown.contains(e.target)) {
            const menu = document.getElementById('userMenuDropdown');
            if (menu) menu.style.display = 'none';
        }
    });

    function uploadAvatarInline(input) {
        if (input.files && input.files[0]) {
            const formData = new FormData();
            formData.append('avatar', input.files[0]);

            // Optimistic UI update
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('menuAvatarPreview');
                const placeholder = document.getElementById('menuAvatarPlaceholder');

                if (placeholder) placeholder.style.display = 'none';
                preview.style.display = 'block';
                preview.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);

            // AJAX Upload
            fetch('<?= BASE_URL ?>/perfil/update-avatar', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Avatar updated');
                        // Update header small avatar too
                        const headerImg = document.querySelector('.header-avatar-img');
                        if (headerImg) {
                            headerImg.src = data.avatar_url;
                        } else {
                            // If it was text, we might need to reload or replace DOM. 
                            // For simplicity, a reload ensures everything is perfect, but "sin redireccionar" requested.
                            // We can live with header updating on next reload, or try to find it.
                            // Let's force reload just the image part if found.
                        }
                    } else {
                        alert('Error: ' + (data.message || 'No se pudo subir la imagen'));
                    }
                })
                .catch(err => console.error(err));
        }
    }
</script>