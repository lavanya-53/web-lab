$(function () {
  $('.menu-toggle').on('click', function () {
    const expanded = $(this).attr('aria-expanded') === 'true';
    $(this).attr('aria-expanded', String(!expanded));
    $('.site-header').toggleClass('menu-open');
  });

  const dob = document.getElementById('dob');
  const form = document.getElementById('application-form');
  if (!dob || !form) return;

  const localDate = (date) => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
  };
  const today = new Date();
  // Prevent future dates in the picker; the 18+ requirement is checked separately.
  dob.max = localDate(today);

  function isAdult(value) {
    if (!value) return false;
    const birth = new Date(`${value}T00:00:00`);
    const now = new Date();
    let age = now.getFullYear() - birth.getFullYear();
    const beforeBirthday = now.getMonth() < birth.getMonth()
      || (now.getMonth() === birth.getMonth() && now.getDate() < birth.getDate());
    if (beforeBirthday) age--;
    return age >= 18;
  }

  dob.addEventListener('input', () => dob.setCustomValidity(''));
  form.addEventListener('submit', (event) => {
    if (!isAdult(dob.value)) {
      event.preventDefault();
      dob.setCustomValidity('Applicants must be at least 18 years old.');
      dob.reportValidity();
    }
  });
});
