 document.addEventListener('DOMContentLoaded', function () {
    const authCard = document.getElementById('authCard');
    const loginTab = document.getElementById('login-tab');
    const signupTab = document.getElementById('signup-tab');

    

    function setCardSize(size) {
        if (size === 'medium') {
            authCard.style.maxWidth = '500px';
        } else if (size === 'large') {
            authCard.style.maxWidth = '800px';
        }
    }

    // Initial size
    if (window.activeTab === 'signup') {
        setCardSize('large');
    } else {
        setCardSize('medium');
    }

    loginTab.addEventListener('click', () => setCardSize('medium'));
    signupTab.addEventListener('click', () => setCardSize('large'));
});