/* ============================================
   MAKHANDA CONNECT - AUTH SYSTEM (FRONTEND)
   ============================================ */

// 1. Check if user is logged in via backend session (passed from PHP)
function getUser() {
    if (window.MakhandaUser) {
        return window.MakhandaUser;
    }
    return null;
}

// 2. Update the Header based on login state
function updateAuthUI() {
    const user = getUser();
    const authButtons = document.getElementById('auth-buttons');

    if (!authButtons) return;

    if (user) {
        // Logged In: Show Logout
        authButtons.innerHTML = `
            <a href="logout.php" class="btn btn-primary btn-sm" style="display: flex; align-items: center; gap: 5px;">
                <i class="fas fa-sign-out-alt"></i> LOG OUT
            </a>
        `;
    } else {
        // Logged Out: Show Login & Register
        authButtons.innerHTML = `
            <a href="signin.html" class="btn btn-outline btn-sm"><i class="fas fa-sign-in-alt"></i> LOGIN</a>
            <a href="UserRegform.html" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> REGISTER</a>
        `;
    }
}

// 3. Logout function
function logoutUser() {
    window.location.href = 'logout.php';
}

// 4. Show Login Required Modal
function showLoginModal(message) {
    const modal = document.getElementById('loginModal');
    const modalMessage = document.getElementById('loginModalMessage');
    
    if (!modal) return;

    if (modalMessage) {
        modalMessage.textContent = message;
    }

    modal.style.display = 'flex';
}

// 5. Close Login Required Modal
function closeLoginModal() {
    const modal = document.getElementById('loginModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// 6. Handle navigation clicks for protected pages (points to signin.html)
function handleProtectedNavigation(event, targetUrl, message) {
    const user = getUser();
    if (!user) {
        event.preventDefault(); // Stop navigation
        showLoginModal(message);
    } else {
        window.location.href = targetUrl;
    }
}

// 7. Run on every page load
document.addEventListener('DOMContentLoaded', function() {
    updateAuthUI();
});