function validateRegister() {
    const name = document.getElementById("name").value.trim();
    const pass = document.getElementById("password").value.trim();
    const phone = document.getElementById("phone").value.trim();

    if (!name || !pass || !phone) {
        alert("رجاءً املأ جميع الحقول المطلوبة");
        return false;
    }
    return true;
}
