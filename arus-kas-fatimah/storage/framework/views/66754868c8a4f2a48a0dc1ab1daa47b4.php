<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar — Arus Kas Fatimah Collection</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins',sans-serif; min-height:100vh; display:flex; background:#FAF9F6; }
        .auth-container { display:flex; width:100%; min-height:100vh; }
        .auth-side { flex:1; display:flex; align-items:center; justify-content:center; padding:2rem; }
        .auth-side.left {
            background: linear-gradient(135deg, #f7dfe2 0%, #fbe9eb 50%, #fdf2f3 100%);
            position:relative; overflow:hidden;
        }
        .auth-side.left::before {
            content:''; position:absolute; top:-50%; left:-50%; width:200%; height:200%;
            background:radial-gradient(circle at 30% 40%, rgba(109,78,58,0.04) 0%, transparent 60%);
            animation:bgDrift 15s ease-in-out infinite;
        }
        @keyframes bgDrift { 0%,100%{transform:translate(0,0)} 50%{transform:translate(-20px,20px)} }
        .auth-side.left::after {
            content:''; position:absolute; bottom:-20%; right:-20%; width:60%; height:60%;
            background:radial-gradient(circle, rgba(247,223,226,0.4) 0%, transparent 70%);
            animation:bgDrift 20s ease-in-out infinite reverse;
        }
        .auth-brand { text-align:center; position:relative; z-index:1; }
        .auth-brand .logo-img {
            height:5rem; width:auto; border-radius:0.6rem;
            margin-bottom:1rem;
            transition: transform 0.5s ease;
        }
        .auth-brand:hover .logo-img { transform: scale(1.06); }
        .auth-brand h1 { font-family:'Playfair Display',serif; font-size:2rem; font-weight:800; color:#6D4E3A; letter-spacing:0.02em; }
        .auth-brand p { font-size:0.85rem; color:#8B6F55; margin-top:0.35rem; }
        .auth-brand .tagline { margin-top:1.5rem; font-size:0.9rem; color:#6D4E3A; line-height:1.6; max-width:280px; }
        .auth-side.right { background:#FAF9F6; }
        .auth-form-wrap { width:100%; max-width:420px; animation: fadeInUp 0.6s ease; }
        @keyframes fadeInUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        .auth-form-wrap .form-title { font-family:'Playfair Display',serif; font-size:1.5rem; font-weight:700; color:#6D4E3A; margin-bottom:0.35rem; }
        .auth-form-wrap .form-subtitle { font-size:0.85rem; color:#8B6F55; margin-bottom:2rem; }
        .auth-card {
            background:#FFF; border-radius:1rem; padding:2rem;
            box-shadow:0 4px 32px rgba(109,78,58,0.08); border:1px solid rgba(109,78,58,0.1);
            transition: box-shadow 0.3s ease;
        }
        .auth-card:hover { box-shadow:0 8px 48px rgba(109,78,58,0.12); }
        .input-group { margin-bottom:1.1rem; }
        .input-group label { display:block; font-size:0.8rem; font-weight:500; color:#6D4E3A; margin-bottom:0.4rem; }
        .input-group .input-field {
            width:100%; padding:0.7rem 1rem; border-radius:0.5rem;
            border:1.5px solid rgba(109,78,58,0.2); font-family:'Poppins',sans-serif;
            font-size:0.9rem; color:#6D4E3A; background:#FAF9F6; outline:none; transition:all 0.25s ease;
        }
        .input-group .input-field:focus { border-color:#6D4E3A; background:#FFF; box-shadow:0 0 0 3px rgba(109,78,58,0.08); }
        .input-group .input-field:hover { border-color:#8B6F55; }
        .btn-auth {
            width:100%; padding:0.8rem; border:none; border-radius:0.5rem;
            background:#6D4E3A; color:#FAF9F6; font-family:'Poppins',sans-serif;
            font-size:0.95rem; font-weight:600; cursor:pointer; transition:all 0.25s ease;
            display:flex; align-items:center; justify-content:center; gap:0.5rem; margin-top:0.25rem;
        }
        .btn-auth:hover { background:#8B6F55; transform:translateY(-2px); box-shadow:0 4px 16px rgba(109,78,58,0.3); }
        .btn-auth:active { transform:translateY(0); }
        .auth-link { text-align:center; margin-top:1.25rem; font-size:0.85rem; color:#8B6F55; }
        .auth-link a { color:#6D4E3A; font-weight:600; text-decoration:none; position:relative; }
        .auth-link a::after { content:''; position:absolute; bottom:-2px; left:0; width:0; height:2px; background:#6D4E3A; transition:width 0.3s ease; }
        .auth-link a:hover::after { width:100%; }
        .fc-toast-container { position: fixed; top: 1.25rem; right: 1.25rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.75rem; pointer-events: none; max-width: 420px; width: 100%; }
        .fc-toast { pointer-events: auto; display: flex; align-items: center; gap: 0.75rem; padding: 0.9rem 1.25rem; border-radius: 0.75rem; background: #FFF; box-shadow: 0 8px 32px rgba(109,78,58,0.18); border: 1px solid rgba(109,78,58,0.12); font-size: 0.85rem; color: #6D4E3A; animation: toastIn 0.4s ease forwards; min-width: 280px; }
        .fc-toast.toast-out { animation: toastOut 0.3s ease forwards; }
        .fc-toast .toast-icon { width: 1.75rem; height: 1.75rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.8rem; }
        .fc-toast.toast-error .toast-icon { background: rgba(220,38,38,0.1); color: #dc2626; }
        .fc-toast.toast-success .toast-icon { background: rgba(5,150,105,0.1); color: #059669; }
        .fc-toast .toast-close { margin-left: auto; background: none; border: none; color: #8B6F55; cursor: pointer; font-size: 1rem; padding: 0.15rem; line-height: 1; transition: color 0.2s; }
        .fc-toast .toast-close:hover { color: #6D4E3A; }
        @keyframes toastIn { from { opacity: 0; transform: translateX(100%) scale(0.9); } to { opacity: 1; transform: translateX(0) scale(1); } }
        @keyframes toastOut { from { opacity: 1; transform: translateX(0) scale(1); } to { opacity: 0; transform: translateX(100%) scale(0.9); } }
        @media (max-width:768px) { .auth-side.left { display:none; } .auth-side.right { padding:1.5rem; } .auth-form-wrap { max-width:100%; } }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-side left">
            <div class="auth-brand">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Fatimah Collection" class="logo-img">
                <h1>Fatimah Collection</h1>
                <p>Sistem Monitoring Arus Kas</p>
                <div class="tagline"><i class="fas fa-wallet"></i> Mulai kelola keuangan bisnis fashion Anda dengan mudah.</div>
            </div>
        </div>
        <div class="auth-side right">
            <div class="auth-form-wrap">
                <div class="form-title">Daftar Akun</div>
                <p class="form-subtitle">Buat akun baru untuk memulai</p>
                <div class="auth-card">
                    <form method="POST" action="<?php echo e(route('register')); ?>">
                        <?php echo csrf_field(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                            <div class="error-box" style="padding:0.75rem 1rem;border-radius:0.5rem;margin-bottom:1.25rem;background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.15);display:flex;align-items:center;gap:0.5rem;font-size:0.8rem;color:#dc2626;"><i class="fas fa-exclamation-circle"></i> <?php echo e($errors->first()); ?></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div class="input-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" class="input-field" placeholder="Nama lengkap" required autofocus>
                        </div>
                        <div class="input-group">
                            <label>Email</label>
                            <input type="email" name="email" class="input-field" placeholder="email@contoh.com" required>
                        </div>
                        <div class="input-group">
                            <label>Kata Sandi</label>
                            <input type="password" name="password" class="input-field" placeholder="Minimal 8 karakter" required>
                        </div>
                        <div class="input-group">
                            <label>Konfirmasi Kata Sandi</label>
                            <input type="password" name="password_confirmation" class="input-field" placeholder="Ulangi kata sandi" required>
                        </div>
                        <button type="submit" class="btn-auth"><i class="fas fa-user-plus"></i> Daftar</button>
                    </form>
                    <div class="auth-link">Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Masuk</a></div>
                </div>
            </div>
        </div>
    </div>
<div id="fcToastContainer" class="fc-toast-container"></div>
<script>
    function showToast(message, type) {
        type = type || 'success';
        var container = document.getElementById('fcToastContainer');
        if (!container) return;
        var icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
        var toast = document.createElement('div');
        toast.className = 'fc-toast toast-' + type;
        toast.innerHTML = '<div class="toast-icon"><i class="fas ' + (icons[type] || icons.success) + '"></i></div><span>' + message + '</span><button class="toast-close" onclick="dismissToast(this)"><i class="fas fa-times"></i></button>';
        container.appendChild(toast);
        setTimeout(function() { dismissToast(toast); }, 4000);
    }
    function dismissToast(el) {
        var toast = el.tagName === 'DIV' ? el : el.closest('.fc-toast');
        if (!toast) return;
        toast.classList.add('toast-out');
        setTimeout(function() { if (toast.parentNode) toast.parentNode.removeChild(toast); }, 300);
    }
    var errBox = document.querySelector('.error-box');
    if (errBox) {
        var msg = errBox.textContent.replace('!', '').trim();
        if (msg) showToast(msg, 'error');
    }
    var flash = document.getElementById('fcFlashData');
    if (flash) {
        showToast(flash.getAttribute('data-message'), flash.getAttribute('data-type') || 'success');
        setTimeout(function() { if (flash.parentNode) flash.parentNode.removeChild(flash); }, 100);
    }
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\arus-kas-fatimah\arus-kas-fatimah\resources\views/auth/register.blade.php ENDPATH**/ ?>