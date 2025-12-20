# 🚀 GP-Factura.Pro - Despliegue en InfinityFree

## ✅ PROYECTO LISTO PARA SUBIR

Este proyecto ya está **100% configurado** para InfinityFree. Solo necesitas:

### 📋 Pasos de Despliegue

#### 1. Exportar Base de Datos Local

```powershell
cd C:\xampp\mysql\bin
.\mysqldump.exe -u root facturacion_electronica > C:\facturacion_electronica.sql
```

#### 2. Importar en InfinityFree

1. Panel InfinityFree → **phpMyAdmin**
2. Selecciona: `if0_38985519_facturacion_electronica`
3. **Importar** → Seleccionar `C:\facturacion_electronica.sql`
4. Click **Continuar**

#### 3. Subir Archivos

**Opción A: File Manager**
1. Panel InfinityFree → **File Manager**
2. Navega a `htdocs/`
3. Elimina archivos por defecto
4. **Upload** → Sube TODA esta carpeta

**Opción B: FTP**
1. Usa FileZilla con credenciales FTP de InfinityFree
2. Sube todo a `htdocs/`

#### 4. Crear Archivo .env

En File Manager de InfinityFree:
1. Navega a `htdocs/`
2. Click derecho en `.env.example` → **Copy**
3. Nombra la copia como `.env`
4. Click derecho en `.env` → **Edit**
5. **Actualiza las credenciales de Google OAuth** (líneas 31-32) con tus credenciales reales
6. Click **Save Changes**

#### 5. Configurar Permisos

En File Manager:
- `public/uploads/` → Permisos: **777**
- `public/assets/` → Permisos: **777**

#### 6. ¡Listo!

Visita: **https://tom07.free.nf**

---

## 🔧 Configuración Incluida

✅ Base de datos: `sql211.infinityfree.com`  
✅ Usuario: `if0_38985519`  
✅ Base de datos: `if0_38985519_facturacion_electronica`  
✅ URL pública: `https://tom07.free.nf`  
✅ Email configurado: `gpfacturapro@gmail.com`  
✅ Google OAuth configurado  

**No necesitas editar NADA.** Todo está listo.

---

## 💻 Desarrollo Local

Si quieres trabajar en local, crea un archivo `.env.local`:

```env
DB_HOST=localhost
DB_NAME=facturacion_electronica
DB_USER=root
DB_PASS=

APP_ENV=development
APP_DEBUG=true
PUBLIC_URL=http://localhost/GP-Factura.Pro

MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=gpfacturapro@gmail.com
MAIL_PASSWORD=qldpshdyzgwoeeha
MAIL_FROM_ADDRESS=gpfacturapro@gmail.com
MAIL_FROM_NAME="GP-Factura.Pro"
MAIL_ENCRYPTION=tls

GOOGLE_CLIENT_ID=your_google_client_id_here
GOOGLE_CLIENT_SECRET=your_google_client_secret_here
```

El sistema usará `.env.local` si existe, sino usará `.env` (producción).

---

## 🐛 Solución de Problemas

**Error de conexión a BD:**
- Verifica que la BD esté importada en InfinityFree
- Revisa que el archivo `.env` esté en la raíz

**Error 500:**
- Configura permisos 777 en `public/uploads/` y `public/assets/`
- Verifica que `.htaccess` esté presente

**Sin estilos:**
- Asegúrate de subir la carpeta `public/` completa

---

## 📞 Soporte

- **Repositorio GitHub:** https://github.com/Tomas06138/GP-Factura.Pro
- **Dominio Producción:** https://tom07.free.nf

---

**¡Todo está listo! Solo sube y funciona.** 🎉
