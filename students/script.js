function toggleSidebar() {
      const sidebar = document.getElementById('leftSidebar');
      const overlay = document.getElementById('overlay');
      sidebar.classList.toggle('open');
      overlay.classList.toggle('show');
    }

    function toggleDarkMode() {
      document.body.classList.toggle("dark-mode");
    }

    function toggleSection(sectionId) {
      const sections = document.querySelectorAll('.section');
      sections.forEach(section => section.classList.remove('active'));

      const selectedSection = document.getElementById(sectionId);
      selectedSection.classList.add('active');
    }

    function toggleSettings() {
      const settingsModal = document.getElementById('settingsModal');
      settingsModal.classList.toggle('active');
    }

    function toggleSettingOptions(settingId) {
      const settingOptions = document.getElementById(settingId);
      settingOptions.style.display = settingOptions.style.display === 'block' ? 'none' : 'block';
    }

    // Language change function
    function changeLanguage(language) {
      const languageElements = document.querySelectorAll('[data-lang]');

      languageElements.forEach(element => {
        const langKey = element.getAttribute('data-lang');
        if (language === 'es') {
          element.textContent = languageData[langKey]['es']; // Spanish translation
        } else {
          element.textContent = languageData[langKey]['en']; // Default to English
        }
      });
    }

    const languageData = {
      "profile": { "en": "Profile", "es": "Perfil" },
      "grades": { "en": "Grades", "es": "Notas" },
      "assignments": { "en": "Assignments", "es": "Tareas" },
      "messages": { "en": "Messages", "es": "Mensajes" },
      "notifications": { "en": "Notifications", "es": "Notificaciones" },
      "settings": { "en": "Settings", "es": "Configuraciones" },
      "change-password": { "en": "Change Password", "es": "Cambiar Contraseña" },
      "google-dark-mode": { "en": "Google Dark Mode", "es": "Modo Oscuro de Google" },
      "toggle-dark-mode": { "en": "Toggle Dark Mode", "es": "Alternar Modo Oscuro" }
    };
    // Toggle the dropdown visibility
function toggleSettingOptions(settingId) {
  const settingOptions = document.getElementById(settingId);
  settingOptions.style.display = settingOptions.style.display === 'block' ? 'none' : 'block';

  const settingItem = document.getElementById(settingId).parentNode;
  settingItem.classList.toggle('open');
}

// Change the mode (light/dark)
function changeMode() {
  const mode = document.getElementById('modeSelect').value;

  if (mode === 'dark') {
    document.body.classList.add('dark-mode');
  } else {
    document.body.classList.remove('dark-mode');
  }
}

// Ensure the default mode is set when the page loads
document.addEventListener('DOMContentLoaded', function() {
  const savedMode = localStorage.getItem('mode') || 'light'; // Default to light
  document.getElementById('modeSelect').value = savedMode;
  if (savedMode === 'dark') {
    document.body.classList.add('dark-mode');
  }
});

// Save the mode to localStorage so it persists across page reloads
function saveMode(mode) {
  localStorage.setItem('mode', mode);
}
  