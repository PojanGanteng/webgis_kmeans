<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>

<style>
/* =========================================================
   GLOBAL
========================================================= */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url('/php_webgiskmeans/public/assets/img/bg-jalan.jpg')
        no-repeat center center fixed;
    background-size: cover;
}

/* =========================================================
   HEADER
========================================================= */
.header {
    width: 100%;
    background: #0057a3;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 40px;
    position: fixed;
    top: 0;
    z-index: 20;
    box-shadow: 0 2px 10px rgba(0,0,0,0.25);
}

.header img {
    height: 85px;
}

.header-title {
    flex: 1;
    text-align: center;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: 1px;
    line-height: 1.3;
}

/* =========================================================
   LOGIN WRAPPER
========================================================= */
.login-container {
    margin-top: 190px;
    display: flex;
    justify-content: center;
    padding: 25px;
}

/* =========================================================
   LOGIN BOX (lebih proporsional)
========================================================= */
.login-box {
    width: 100%;
    max-width: 380px;
    padding: 35px;
    border-radius: 22px;

    /* Glass effect */
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.35);

    /* Shadow */
    box-shadow: 0 15px 45px rgba(0,0,0,0.35);

    animation: fadeSlide 1s ease-out;
    transition: 0.3s ease;
}

.login-box:hover {
    transform: translateY(-6px);
}

/* =========================================================
   ANIMATION
========================================================= */
@keyframes fadeSlide {
    from { opacity: 0; transform: translateY(45px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* =========================================================
   TITLE TEXT
========================================================= */
.login-box h2 {
    text-align: center;
    color: #fff;
    margin-bottom: 25px;
    font-size: 24px;
}

/* =========================================================
   INPUT GROUP FIXED & CLEAN
========================================================= */
.input-group {
    position: relative;
    margin-bottom: 20px;
}

.input-group input {
    width: 100%;
    height: 48px;

    padding: 0 48px 0 16px;

    border: none;
    outline: none;
    border-radius: 12px;

    background: rgba(255,255,255,0.92);

    font-size: 15px;
    letter-spacing: 0.3px;

    box-shadow: 0 2px 12px rgba(0,0,0,0.15);
}

.input-group input:focus {
    box-shadow: 0 0 8px rgba(0,123,255,0.75);
}

.input-group i {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    color: #444;
    pointer-events: none;
}

/* =========================================================
   BUTTON
========================================================= */
button {
    width: 100%;
    height: 48px;

    background: #007bff;
    border: none;
    border-radius: 12px;

    color: white;
    font-size: 17px;
    letter-spacing: 0.4px;
    font-weight: 500;

    cursor: pointer;
    transition: 0.25s ease-in-out;
}

button:hover {
    background: #0066d7;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
</style>


</head>

<body>

<!-- OVERLAY -->
<div class="overlay"></div>

<!-- HEADER -->
<div class="header">
    <img src="/php_webgiskmeans/public/assets/img/logo_pu.jpg" alt="PU">
    <div class="header-title">
        SISTEM PREDIKSI KERUSAKAN JALAN <br>
        KABUPATEN LABUHAN BATU UTARA
    </div>
    <img src="/php_webgiskmeans/public/assets/img/logo_labura.png" alt="Labura">
</div>

<!-- LOGIN FORM -->
<div class="login-container">
    <form class="login-box" method="POST" action="views/login_process.php">
        <h2>Login Admin</h2>

        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
            <i class="fas fa-user"></i>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
            <i class="fas fa-lock"></i>
        </div>

        <button type="submit">Login</button>
    </form>
</div>

<!-- ICON -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</body>
</html>
