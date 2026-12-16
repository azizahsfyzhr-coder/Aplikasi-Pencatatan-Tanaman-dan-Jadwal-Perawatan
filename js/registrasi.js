// Untuk Password Utama
const togglePassword = document.querySelector('#togglePassword');
const password = document.querySelector('#password');

if (togglePassword && password) {
  togglePassword.addEventListener('click', function () {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    this.classList.toggle('fa-eye-slash');
  });
}

// Untuk Konfirmasi Password (jika ada)
const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
const confirmPassword = document.querySelector('#confirmPassword');

if (toggleConfirmPassword && confirmPassword) {
  toggleConfirmPassword.addEventListener('click', function () {
    const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
    confirmPassword.setAttribute('type', type);
    this.classList.toggle('fa-eye-slash');
  });
}

const registrationForm = document.querySelector('#registrationForm');
const nameInput = document.querySelector('#name');
const usernameInput = document.querySelector('#username');
const registrationPasswordInput = document.querySelector('#password');

if (registrationForm && nameInput && usernameInput && registrationPasswordInput) {
  const validateName = () => {
    const name = nameInput.value.trim();
    nameInput.setCustomValidity(
      name && !/^[\p{L} ]+$/u.test(name)
        ? 'Nama hanya boleh berisi huruf dan spasi.'
        : ''
    );
  };

  const validatePassword = () => {
    registrationPasswordInput.setCustomValidity(
      registrationPasswordInput.value &&
      !/^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+$/.test(registrationPasswordInput.value)
        ? 'Password harus berisi huruf dan angka, tanpa simbol.'
        : ''
    );
  };

  const validateUsername = () => {
    usernameInput.setCustomValidity(
      usernameInput.value && !/^[A-Za-z]+$/.test(usernameInput.value)
        ? 'Username hanya boleh berisi huruf.'
        : ''
    );
  };

  nameInput.addEventListener('input', validateName);
  usernameInput.addEventListener('input', validateUsername);
  registrationPasswordInput.addEventListener('input', validatePassword);
  registrationForm.addEventListener('submit', () => {
    validateName();
    validateUsername();
    validatePassword();
  });
}