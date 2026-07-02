<!DOCTYPE html>
<html>
<head>
<title>HR System</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial;
}

body {
    height: 100vh;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* GLASS CARD */
.container {
    width: 360px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    text-align: center;
    color: white;
    animation: fadeIn 1s ease;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

h2 {
    margin-bottom: 15px;
}

/* INPUTS */
input, select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: none;
    border-radius: 8px;
}

/* BUTTON */
button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    background: #00c9a7;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #00a78e;
}

/* TOGGLE TEXT */
.toggle {
    margin-top: 15px;
    cursor: pointer;
    color: #ddd;
}

.toggle:hover {
    text-decoration: underline;
}

/* FORMS */
.form {
    display: none;
}

.active {
    display: block;
}

/* ICON */
img {
    width: 70px;
    margin-bottom: 10px;
}
</style>

<script>
function showLogin() {
    document.getElementById("registerForm").classList.remove("active");
    document.getElementById("loginForm").classList.add("active");
}

function showRegister() {
    document.getElementById("loginForm").classList.remove("active");
    document.getElementById("registerForm").classList.add("active");
}
</script>

</head>

<body>

<div class="container">

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">

<!-- REGISTER FIRST -->
<div id="registerForm" class="form active">
    <h2>Create Account   (HR OPERATION SYSTEMS)</h2>

    <form method="POST" action="register.php">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>
    </form>

    <div class="toggle" onclick="showLogin()">
        Already have an account? Login
    </div>
</div>

<!-- LOGIN -->
<div id="loginForm" class="form">
    <h2>Welcome Back(HR OPERATION SYSTEM)</h2>

    <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="role">
            <option value="HR">HR</option>
            <option value="Applicant">Applicant</option>
        </select>

        <button type="submit">Login</button>
    </form>

    <div class="toggle" onclick="showRegister()">
        New user? Create account
    </div>
</div>

</div>

</body>
</html>