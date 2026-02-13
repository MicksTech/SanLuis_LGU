
document.getElementById('currentDate').textContent = new Date().getFullYear();

// Mobile nav toggle
const navToggle = document.querySelector('header button');
const navMenu = document.querySelector("header ul.d-md-none");

navToggle.addEventListener('click', function () {
    navMenu.classList.toggle('d-none');
});

// Show user role as popup
const role = document.body.dataset.role;
if (role && role !== 'guest') {
    alert('Welcome! Your role is: ' + role);
}

const logoutBtn = document.getElementById('logoutBtn');
const settingsBtn = document.getElementById('settingsBtn');
const homePage = document.getElementById('homePage');

logoutBtn.addEventListener('click', function () {
    window.location.href = 'loginForm.php';
});

settingsBtn.addEventListener('click', function () {
   window.location.href = 'AdminUser/SeeProfileAdminUser.php';
}); 

homePage.addEventListener('click', function () {
    window.location.href = '../homePage.php';
});