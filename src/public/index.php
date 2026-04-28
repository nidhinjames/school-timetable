<?php include 'includes/header.php'; ?>

<div class="container d-flex justify-content-center align-items-center vh-100">
    
    <div class="card shadow p-4" style="width: 350px;">
        
        <h3 class="text-center mb-3">Login</h3>

        <!-- Error -->
        <div id="error" class="alert alert-danger d-none"></div>

        <input type="email" id="email" class="form-control mb-3" placeholder="Email">

        <input type="password" id="password" class="form-control mb-2" placeholder="Password">

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" onclick="togglePassword()">
            <label class="form-check-label">Show Password</label>
        </div>

        <button class="btn btn-primary w-100" onclick="login()">Login</button>

    </div>

</div>

<script>
function login() {
    fetch('/api/login.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            window.location = '/public/dashboard.php';
        } else {
            let errorBox = document.getElementById('error');
            errorBox.classList.remove('d-none');
            errorBox.innerText = "Invalid email or password";
        }
    });
}

function togglePassword() {
    let p = document.getElementById("password");
    p.type = p.type === "password" ? "text" : "password";
}
</script>

<?php include 'includes/footer.php'; ?>