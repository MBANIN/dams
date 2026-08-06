const profileToggle = document.getElementById('profileToggle');
const profileDropdown = document.getElementById('profileDropdown');

profileToggle?.addEventListener('click', () => {
  const isHidden = profileDropdown.hasAttribute('hidden');
  if (isHidden) {
    profileDropdown.removeAttribute('hidden');
    profileToggle.setAttribute('aria-expanded', 'true');
  } else {
    profileDropdown.setAttribute('hidden', '');
    profileToggle.setAttribute('aria-expanded', 'false');
  }
});

document.addEventListener('click', (event) => {
  if (!profileToggle || !profileDropdown) return;

  const clickInside = profileToggle.contains(event.target) || profileDropdown.contains(event.target);
  if (!clickInside) {
    profileDropdown.setAttribute('hidden', '');
    profileToggle.setAttribute('aria-expanded', 'false');
  }
});
