/**
 * Topup Agency Audit Popup
 */

function taOpen() {
    document.getElementById('ta-overlay').classList.add('ta-active');
}

function taClose() {
    document.getElementById('ta-overlay').classList.remove('ta-active');
}

// Close popup on ESC key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        taClose();
    }
});

// Open popup
document.addEventListener('click', function (e) {
    if (e.target.closest('.open-audit-popup')) {
        e.preventDefault();
        taOpen();
    }
});

// Submit Form
async function taSubmit() {

    const form = document.getElementById('ta-form');

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const btn = document.getElementById('ta-btn');

    btn.textContent = 'Sending...';
    btn.disabled = true;

    try {

        const response = await fetch('https://api.web3forms.com/submit', {
            method: 'POST',
            body: new FormData(form)
        });

        const data = await response.json();

        if (data.success) {

            document.getElementById('ta-form-wrap').style.display = 'none';
            document.getElementById('ta-success').style.display = 'block';

        } else {

            btn.textContent = '🚀 Request Free Audit';
            btn.disabled = false;

            alert('Something went wrong. Please try again.');

        }

    } catch (error) {

        btn.textContent = '🚀 Request Free Audit';
        btn.disabled = false;

        alert('Network error. Please try again.');

    }

}