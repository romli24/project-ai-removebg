<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register - Abyakta Digital</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

:root{
    --maroon-deep:#4A0E1A;
    --maroon-core:#7B1D2E;
    --gold:#F0B44A;
    --gold-light:#FAD88A;
    --white:#FFFFFF;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'DM Sans',sans-serif;

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:30px;

    background:
    radial-gradient(
        circle at top right,
        rgba(240,180,74,.15),
        transparent 30%
    ),
    linear-gradient(
        160deg,
        var(--maroon-deep),
        #611424,
        #320912
    );
}

.auth-card{
    width:100%;
    max-width:500px;

    padding:40px;

    border-radius:25px;

    background:rgba(255,255,255,.08);

    backdrop-filter:blur(15px);

    border:1px solid rgba(255,255,255,.1);
}

.logo{
    text-align:center;

    font-family:'Playfair Display',serif;

    color:white;

    font-size:2rem;

    font-weight:900;

    margin-bottom:10px;
}

.logo span{
    color:var(--gold);
}

.subtitle{
    text-align:center;

    color:rgba(255,255,255,.7);

    margin-bottom:30px;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;

    margin-bottom:8px;

    color:var(--gold-light);
}

.form-group input{
    width:100%;

    padding:14px;

    border:none;

    border-radius:12px;

    background:rgba(255,255,255,.1);

    color:white;

    font-size:14px;
}

.form-group input:focus{
    outline:none;
    border:1px solid var(--gold);
}

.form-group input::placeholder{
    color:rgba(255,255,255,.4);
}

.btn-register{
    width:100%;

    padding:14px;

    border:none;

    border-radius:100px;

    cursor:pointer;

    background:linear-gradient(
        135deg,
        var(--gold),
        #E8993A
    );

    color:var(--maroon-deep);

    font-weight:700;

    transition:.3s;
}

.btn-register:hover{
    transform:translateY(-2px);
}

.footer-link{
    text-align:center;

    margin-top:20px;

    color:white;
}

.footer-link a{
    color:var(--gold);

    text-decoration:none;
}

.alert{
    padding:14px;

    border-radius:12px;

    margin-bottom:20px;

    font-size:14px;
}

.alert-success{
    background:rgba(76,175,80,.15);

    border:1px solid rgba(76,175,80,.4);

    color:#8BC34A;
}

.alert-error{
    background:rgba(244,67,54,.15);

    border:1px solid rgba(244,67,54,.4);

    color:#FF8A80;
}

.alert ul{
    padding-left:18px;
}

.field-error{
    display:block;

    margin-top:6px;

    color:#FF8A80;

    font-size:13px;
}

</style>
</head>

<body>

<div class="auth-card">

    <div class="logo">
        Abyakta <span>Digital</span>
    </div>

    <p class="subtitle">
        Buat akun baru
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}">

            @error('name')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label>Email</label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}">

            @error('email')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label>Password</label>

            <input
                type="password"
                name="password">

            @error('password')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <button
            type="submit"
            class="btn-register">
            Daftar
        </button>

    </form>

    <div class="footer-link">
        Sudah punya akun?
        <a href="{{ route('login') }}">
            Login Sekarang
        </a>
    </div>

</div>

</body>
</html>
