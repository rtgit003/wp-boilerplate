// header.php — mobile menu and submenus, without Bootstrap JS.

export default function nav(root) {
  const toggler = root.querySelector('.navbar-toggler');
  const menu = root.querySelector('.navbar-collapse');
  const toggles = root.querySelectorAll('.submenu-toggle');

  const setOpen = (button, target, open) => {
    target?.classList.toggle('show', open);
    button?.setAttribute('aria-expanded', String(open));
  };

  const closeSubmenus = () => toggles.forEach((btn) => setOpen(btn, btn.nextElementSibling, false));

  toggler?.addEventListener('click', () => {
    setOpen(toggler, menu, !menu.classList.contains('show'));
  });

  toggles.forEach((btn) => {
    btn.addEventListener('click', () => {
      const submenu = btn.nextElementSibling;
      const open = !submenu.classList.contains('show');
      closeSubmenus();
      setOpen(btn, submenu, open);
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeSubmenus();
      setOpen(toggler, menu, false);
    }
  });

  document.addEventListener('click', (event) => {
    if (!root.contains(event.target)) {
      closeSubmenus();
    }
  });
}
