// app.js
function checkform() {
    // Sab fields ki values lena
    var user = document.getElementById('username').value;
    var email = document.getElementById('email').value;
    var pass = document.getElementById('password').value;
    var confirm = document.getElementById('confirmPassword').value;

    // 1. Check karein ke koi dabba khali to nahi
    if (user == "" || email == "" || pass == "" || confirm == "") {
        alert("Meharbani karke saari maloomat bharein!");
        return false;
    }

    // 2. Check karein ke password aur confirm password ek jaise hain
    if (pass !== confirm) {
        alert("Passwords ek jaise nahi hain! Dubara check karein.");
        return false;
    }

    // 3. Agar sab sahi hai to form ko PHP file ke paas bhej dein
    document.getElementById('registerForm').submit();
}