const PWA_TOKEN_KEY = 'pwa_token';

function getStoredToken() {
    return localStorage.getItem(PWA_TOKEN_KEY);
}

function setStoredToken(token) {
    localStorage.setItem(PWA_TOKEN_KEY, token);
}

export async function ensurePwaToken() {
    const existing = getStoredToken();
    if (existing) return existing;

    if (!navigator.onLine) return null;

    const csrf = document.querySelector('meta[name="csrf-token"]')
        .getAttribute('content');

    const res = await fetch('/pwa/token', {
        method: 'POST', 
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
        }
    });

    if (!res.ok) {
        throw new Error('Failed to retrieve pwa token');
    }

    const data = await res.json();
    setStoredToken(data.token);
    return data.token;
}