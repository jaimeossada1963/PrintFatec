const root = document.documentElement;
const savedTheme = localStorage.getItem('printfatec-theme');
if (savedTheme) root.setAttribute('data-bs-theme', savedTheme);

document.getElementById('themeToggle')?.addEventListener('click', () => {
    const theme = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', theme);
    localStorage.setItem('printfatec-theme', theme);
});

document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    document.getElementById('sidebar')?.classList.toggle('open');
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});
