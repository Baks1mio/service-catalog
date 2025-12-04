document.addEventListener('DOMContentLoaded', () => {
  const detailContainer = document.getElementById('service-detail');
  if (!detailContainer) return;

  const urlParams = new URLSearchParams(window.location.search);
  const id = urlParams.get('id');
  if (!id) {
    detailContainer.innerHTML = '<div class="error">Не указан id услуги</div>';
    return;
  }

  fetch(`/api/oneService.php?id=${encodeURIComponent(id)}`)
    .then(res => {
      if (res.status === 404) throw new Error('Услуга не найдена');
      if (!res.ok) throw new Error('Ошибка');
      return res.json();
    })
    .then(service => {
      detailContainer.innerHTML = renderDetail(service);
      const hid = document.getElementById('request-service-id-detail');
      if (hid) hid.value = service.id;
    })
    .catch(err => {
      detailContainer.innerHTML = `<div class="error">Ошибка: ${err.message}</div>`;
    });

  // Обработка формы на странице детали
  const form = document.getElementById('request-form-detail');
  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('request-name-detail').value.trim();
      const contact = document.getElementById('request-contact-detail').value.trim();
      const serviceId = document.getElementById('request-service-id-detail').value || null;
      const feedback = document.getElementById('request-feedback-detail');
      if (!name || !contact) {
        feedback.textContent = 'Заполните все поля';
        feedback.className = 'error';
        return;
      }
      fetch('/api/submit_request.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({name, contact, service_id: serviceId})
      }).then(r => r.json())
        .then(resp => {
          if (resp.ok) {
            feedback.textContent = 'Заявка отправлена';
            feedback.className = 'success';
            form.reset();
            console.log('request saved', resp);
          } else {
            feedback.textContent = resp.error || 'Ошибка';
            feedback.className = 'error';
          }
        }).catch(err => {
          feedback.textContent = 'Ошибка: ' + err.message;
          feedback.className = 'error';
        });
    });
  }
});

function renderDetail(s) {
  return `
    <article class="service-detail">
      <h2>${escapeHtml(s.title)}</h2>
      <p class="price">${s.price.toLocaleString('ru-RU')} ₽</p>
      <div class="desc">${escapeHtml(s.description)}</div>
    </article>
  `;
}

function escapeHtml(str) {
  return String(str)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}
