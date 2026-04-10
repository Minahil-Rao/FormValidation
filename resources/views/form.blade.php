<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Outfit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #f5f3ef;
            --white: #ffffff;
            --text: #1a1a1a;
            --muted: #9a9082;
            --border: #e8e2d9;
            --accent: #c07850;
            --accent-light: #f9f0e8;
            --shadow: rgba(100, 80, 60, 0.08);
        }

        body {
            background: var(--bg);
            background-image: radial-gradient(circle at 20% 20%, #ede8df 0%, transparent 60%),
                              radial-gradient(circle at 80% 80%, #e8ddd4 0%, transparent 60%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            padding: 2rem;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 1.6fr;
            max-width: 820px;
            width: 100%;
            background: var(--white);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px var(--shadow), 0 2px 8px var(--shadow);
            animation: rise 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(32px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Left Panel */
        .panel {
            background: linear-gradient(160deg, #2d2420 0%, #4a3428 100%);
            padding: 3rem 2.2rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .panel-logo {
            width: 36px;
            height: 36px;
            background: var(--accent);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .panel-heading {
            font-family: 'Cormorant Garamond', serif;
            color: #f5f0ea;
            font-size: 2.1rem;
            line-height: 1.25;
            margin-top: 2.5rem;
        }

        .panel-heading span {
            color: var(--accent);
        }

        .panel-sub {
            color: #9a8880;
            font-size: 0.85rem;
            line-height: 1.7;
            margin-top: 1rem;
            font-weight: 300;
        }

        .panel-dots {
            display: flex;
            gap: 6px;
            margin-top: 3rem;
        }

        .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #4a3c36;
        }

        .dot.active {
            background: var(--accent);
            width: 20px;
            border-radius: 3px;
        }

        /* Right Form */
        .form-side {
            padding: 3rem 2.8rem;
        }

        .form-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.7rem;
            color: var(--text);
            font-weight: 600;
        }

        .step-badge {
            font-size: 0.72rem;
            color: var(--muted);
            background: var(--accent-light);
            padding: 4px 12px;
            border-radius: 100px;
            letter-spacing: 0.05em;
        }

        /* Avatar Upload */
        .avatar-row {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            margin-bottom: 2rem;
            padding: 1rem;
            background: var(--accent-light);
            border-radius: 14px;
            border: 1px solid #f0e4d4;
        }

        .avatar-circle {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #e8d8c8;
            border: 2px dashed #d4b898;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            overflow: hidden;
            flex-shrink: 0;
            position: relative;
            cursor: pointer;
        }

        .avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
            border-radius: 50%;
        }

        .avatar-circle input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .avatar-info h4 {
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--text);
        }

        .avatar-info p {
            font-size: 0.75rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .avatar-info .upload-btn {
            display: inline-block;
            margin-top: 6px;
            font-size: 0.75rem;
            color: var(--accent);
            font-weight: 500;
            cursor: pointer;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        @error('image')
        .avatar-row { border-color: #ffb3b3; background: #fff5f5; }
        @enderror

        /* Fields */
        .field-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .field.full { grid-column: 1 / -1; }

        label {
            font-size: 0.72rem;
            font-weight: 500;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.9rem;
            pointer-events: none;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 0.75rem 0.9rem 0.75rem 2.4rem;
            background: #faf9f7;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            color: var(--text);
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: var(--accent);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(192, 120, 80, 0.1);
        }

        input::placeholder { color: #ccc4bb; }

        .error {
            font-size: 0.73rem;
            color: #d95f5f;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .alert-success {
            background: #f0faf0;
            border: 1px solid #a8d8a8;
            color: #3a7a3a;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
        }

        /* Submit */
        .submit-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.8rem;
        }

        .terms {
            font-size: 0.73rem;
            color: var(--muted);
            max-width: 180px;
            line-height: 1.5;
        }

        .terms a { color: var(--accent); text-decoration: none; }

        button[type="submit"] {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.92rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 4px 14px rgba(192, 120, 80, 0.3);
        }

        button[type="submit"]:hover {
            background: #b06840;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(192, 120, 80, 0.4);
        }

        @media (max-width: 640px) {
            .container { grid-template-columns: 1fr; }
            .panel { display: none; }
            .form-side { padding: 2rem 1.5rem; }
            .field-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="container">

    {{-- Left Panel --}}
    <div class="panel">
        <div class="panel-logo">✦</div>
        <div>
            <h2 class="panel-heading">Create your <span>profile</span> with us.</h2>
            <p class="panel-sub">Join thousands of users. Fill in your details and get started in less than a minute.</p>
        </div>
        <div class="panel-dots">
            <div class="dot active"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </div>

    {{-- Right Form --}}
    <div class="form-side">

        <div class="form-top">
            <h2 class="form-title">Your Details</h2>
            <span class="step-badge">Step 1 of 3</span>
        </div>

        @if(session('success'))
            <div class="alert-success">✓ {{ session('success') }}</div>
        @endif

        <form method="POST" action="/form" enctype="multipart/form-data">
            @csrf

            {{-- Avatar Upload --}}
            <div class="avatar-row">
                <div class="avatar-circle" id="avatarCircle">
                    <span id="avatarEmoji">🙂</span>
                    <img id="avatarPreview" src="" alt="Preview">
                    <input type="file" name="image" id="imageInput" accept="image/*">
                </div>
                <div class="avatar-info">
                    <h4>Profile Photo</h4>
                    <p>JPG, PNG, GIF — max 2MB</p>
                    <span class="upload-btn" onclick="document.getElementById('imageInput').click()">Upload photo →</span>
                    @error('image')
                        <p class="error">⚠ {{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Fields Grid --}}
            <div class="field-grid">

                <div class="field">
                    <label for="name">Full Name</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input type="text" id="name" name="name"
                               placeholder="Minahil Khan"
                               value="{{ old('name') }}">
                    </div>
                    @error('name')
                        <p class="error">⚠ {{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="phone">Phone Number</label>
                    <div class="input-wrap">
                        <span class="input-icon">📞</span>
                        <input type="tel" id="phone" name="phone"
                               placeholder="+92 300 0000000"
                               value="{{ old('phone') }}">
                    </div>
                    @error('phone')
                        <p class="error">⚠ {{ $message }}</p>
                    @enderror
                </div>

                <div class="field full">
                    <label for="email">Email Address</label>
                    <div class="input-wrap">
                        <span class="input-icon">✉️</span>
                        <input type="email" id="email" name="email"
                               placeholder="you@example.com"
                               value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <p class="error">⚠ {{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="submit-row">
                <p class="terms">By submitting you agree to our <a href="#">Terms</a> & <a href="#">Privacy Policy</a>.</p>
                <button type="submit">Continue <span>→</span></button>
            </div>

        </form>
    </div>
</div>

<script>
    const input = document.getElementById('imageInput');
    const preview = document.getElementById('avatarPreview');
    const emoji = document.getElementById('avatarEmoji');

    input.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
            emoji.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
</script>

</body>
</html>