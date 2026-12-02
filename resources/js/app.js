const $ = (id) => document.getElementById(id); // atalho pra não precisar chamar getById toda hora

window.togglePassword = (id) => {
    const input = $(id);
    input.type = input.type === 'password' ? 'text' : 'password';
};

window.toggleMenu = () => {
    const nav = $('mobileNav');
    // nav.hidden = nav.hidden ? false : true;

    $('mobileNav').classList.toggle('hidden');
};

const toast = document.getElementById('toast');

if (toast) {
    setTimeout(() => toast.remove(), 4000);
}
