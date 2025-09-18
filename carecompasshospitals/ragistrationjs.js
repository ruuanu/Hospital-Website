function validateForm() {
    const firstName = document.getElementById('firstName').value;
    const lastName = document.getElementById('lastName').value;
    const email = document.getElementById('email').value;
    const nationalId = document.getElementById('id').value;
    const phone = document.getElementById('phone').value;
    const dob = document.getElementById('dob').value;
    const hospital = document.getElementById('hospital').value;
    const gender = document.querySelector('input[name="gender"]:checked');
    const address = document.getElementById('address').value;
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    if (!firstName || !lastName || !email || !nationalId || !phone || !dob || !hospital || !gender || !address || !username || !password) {
        alert("Please fill in all fields.");
        return false;
    }


    if (password.length < 4) {
        alert("Password must be at least 4 characters long.");
        return false;
    }

    return true;
}
