<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Laravel Parfum</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0c0b0a;
            --bg-soft: #141210;
            --surface: #1c1916;
            --gold: #c9a962;
            --gold-light: #e8d5a3;
            --cream: #f5f0e8;
            --muted: #9a9080;
            --border: rgba(201, 169, 98, 0.18);
            --radius: 4px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Subtle background glow, matching store's hero background */
        body::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(201, 169, 98, 0.08) 0%, transparent 70%);
            top: -10%;
            right: -10%;
            z-index: 0;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(201, 169, 98, 0.05) 0%, transparent 70%);
            bottom: -10%;
            left: -10%;
            z-index: 0;
            pointer-events: none;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 3rem 2.5rem;
            border-radius: var(--radius);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            position: relative;
            z-index: 10;
        }

        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            color: var(--gold-light);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .brand span {
            color: var(--gold);
        }

        .subtitle {
            font-size: 0.85rem;
            color: var(--muted);
            text-align: center;
            letter-spacing: 0.05em;
            margin-bottom: 2.5rem;
            text-transform: uppercase;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--gold-light);
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            background: rgba(12, 11, 10, 0.6);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 12px 16px;
            font-family: inherit;
            color: var(--cream);
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 2px rgba(201, 169, 98, 0.1);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.5rem;
            margin-bottom: 2rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: var(--muted);
            cursor: pointer;
            user-select: none;
        }

        .remember-me input {
            accent-color: var(--gold);
            cursor: pointer;
        }

        .btn-submit {
            display: block;
            width: 100%;
            background: var(--gold);
            color: #12100e;
            border: none;
            padding: 14px;
            font-family: inherit;
            font-size: 0.82rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            border-radius: var(--radius);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: var(--gold-light);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(201, 169, 98, 0.2);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .error-message {
            background: rgba(160, 64, 64, 0.15);
            border: 1px solid rgba(160, 64, 64, 0.3);
            color: #ff8888;
            padding: 12px 16px;
            border-radius: var(--radius);
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 2rem;
            font-size: 0.8rem;
            color: var(--muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: var(--gold);
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="brand">Laravel <span>Parfum</span></div>
        <div class="subtitle">Admin Panel Access</div>

        @if($errors->any())
            <div class="error-message">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    class="form-input" 
                    placeholder="Masukkan email Anda" 
                    required 
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-input" 
                    placeholder="Masukkan password Anda" 
                    required
                >
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember" id="remember">
                    <span>Ingat Saya</span>
                </label>
            </div>

            <button type="submit" class="btn-submit">Login</button>
        </form>

        <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Toko</a>
    </div>

</body>
</html>
