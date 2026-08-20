// Check for saved theme preference or respect OS preference
const getPreferredTheme = () => {
  const savedTheme = localStorage.getItem('theme');
  if (savedTheme) {
    return savedTheme;
  }
  return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
};

// Set the theme
const setTheme = (theme) => {
  if (theme === 'dark') {
    document.body.classList.add('dark-mode');
    if (document.getElementById('darkModeToggle')) {
      document.getElementById('darkModeToggle').textContent = '☀️';
      document.getElementById('darkModeToggle').setAttribute('aria-label', 'Switch to light mode');
    }
  } else {
    document.body.classList.remove('dark-mode');
    if (document.getElementById('darkModeToggle')) {
      document.getElementById('darkModeToggle').textContent = '🌙';
      document.getElementById('darkModeToggle').setAttribute('aria-label', 'Switch to dark mode');
    }
  }
  localStorage.setItem('theme', theme);
};

// Initialize theme
document.addEventListener('DOMContentLoaded', () => {
  const currentTheme = getPreferredTheme();
  setTheme(currentTheme);
});

// Toggle theme
const toggleTheme = () => {
  const currentTheme = localStorage.getItem('theme') || 'light';
  const newTheme = currentTheme === 'light' ? 'dark' : 'light';
  setTheme(newTheme);
};

// Add event listener to toggle button if it exists
if (document.getElementById('darkModeToggle')) {
  document.getElementById('darkModeToggle').addEventListener('click', toggleTheme);
}