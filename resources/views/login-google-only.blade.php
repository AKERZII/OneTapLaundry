<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - OneTapLaundry</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-container { background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 450px; overflow: hidden; }
        
        .header { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; padding: 40px 30px; text-align: center; }
        .logo { font-size: 42px; margin-bottom: 15px; }
        .title { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
        .subtitle { font-size: 16px; opacity: 0.9; font-weight: 400; }
        
        .content { padding: 40px 30px; }
        
        .message { padding: 15px; border-radius: 10px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; font-size: 14px; }
        .message.success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .message.error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        
        .google-btn { width: 100%; background: #4285F4; color: white; border: none; padding: 18px; border-radius: 12px; font-size: 16px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 12px; transition: all 0.3s; margin-bottom: 20px; }
        .google-btn:hover { background: #3367D6; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(66, 133, 244, 0.3); }
        .google-icon { width: 22px; height: 22px; background: white; border-radius: 4px; padding: 4px; }
        
        .alternative-options { margin-top: 25px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: center; }
        .alt-link { color: #4f46e5; text-decoration: none; font-weight: 500; font-size: 14px; }
        .alt-link:hover { text-decoration: underline; }
        
        .footer { text-align: center; padding: 20px; color: white; font-size: 14px; opacity: 0.9; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="header">
            <div class="logo">🏪</div>
            <h1 class="title">OneTapLaundry</h1>
            <p class="subtitle">Sistema de gestión para tintorerías</p>
        </div>
        
        <div class="content">
            @if(session('success'))
                <div class="message success">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="message error">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif
            
            <button class="google-btn" onclick="window.location.href='{{ route('google.redirect') }}'">
                <img src="https://www.google.com/favicon.ico" alt="Google" class="google-icon">
                Iniciar sesión con Google
            </button>
            
            <div class="alternative-options">
                <p style="color: #64748b; font-size: 14px; margin-bottom: 10px;">¿Problemas con Google?</p>
                <a href="{{ route('login.tradicional') }}" class="alt-link">
                    Usar email y contraseña
                </a>
                <span style="color: #cbd5e1; margin: 0 10px;">•</span>
                <a href="{{ route('debug.test-user') }}" class="alt-link">
                    Acceso de prueba
                </a>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>© {{ date('Y') }} OneTapLaundry. Sistema profesional para tintorerías.</p>
    </div>
</body>
</html>