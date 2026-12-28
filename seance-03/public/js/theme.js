const racine = document.documentElement;
racine.dataset.bsTheme = localStorage.getItem('theme') || 'light';

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('boutonTheme').addEventListener('click', () => {
        const theme = racine.dataset.bsTheme === 'dark' ? 'light' : 'dark';
        racine.dataset.bsTheme = theme;
        localStorage.setItem('theme', theme);
    });
});
