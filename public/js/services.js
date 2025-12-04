document.addEventListener('DOMContentLoaded', () => {
  const list = document.getElementById('services-list');
  if (list) {
    // Загружаем список услуг
    fetch('/api/services.php')
      .then(res => {
        if (!res.ok) throw new Error('Ошибка');
        return res.json();
      })
      .then(data => {
        if (!Array.isArray(data)) throw new Error('Ошибка данных');
        list.innerHTML = data.map(s => renderCard(s)).join('');
        // повесим обработчики на ссылки
        document.querySelectorAll('.service-card a').forEach(a => {
          a.addEventListener('click', (e) => {
            // переход - обычный переход, не блокируем
          });
        });
      })
      .catch(err => {
        list.innerHTML = `<div class="error">Ошибка при загрузке услуг: ${err.message}</div>`;
      });
  }

  // Обработка отправки формы "Оставить заявку" на странице списка
  const requestForm = document.getElementById('request-form');
  if (requestForm) {
    requestForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('request-name').value.trim();
      const contact = document.getElementById('request-contact').value.trim();

      const feedback = document.getElementById('request-feedback');
      feedback.textContent = '';

      // Простая валидация
      if (!name || !contact) {
        feedback.textContent = 'Пожалуйста, заполните все поля.';
        feedback.className = 'error';
        return;
      }

      // Отправляем на сервер 
      fetch('/api/submit_request.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({name, contact, service_id: null})
      }).then(r => r.json())
        .then(resp => {
          if (resp.ok) {
            feedback.textContent = 'Заявка отправлена. Спасибо!';
            feedback.className = 'success';
            requestForm.reset();
            console.log('request saved', resp);
          } else {
            feedback.textContent = resp.error || 'Ошибка при отправке';
            feedback.className = 'error';
          }
        }).catch(err => {
          feedback.textContent = 'Ошибка при отправке: ' + err.message;
          feedback.className = 'error';
        });
    });
  }
});

// Рендер карточки услуги
function renderCard(s) {
  // краткое описание - обрезаем до ~120 символов
  const short = s.description.length > 120 ? s.description.slice(0, 117) + '...' : s.description;
  return `
    <article class="service-card">
      <h3>${escapeHtml(s.title)}</h3>
      <p class="price">${s.price.toLocaleString('ru-RU')} ₽</p>
      <p class="desc">${escapeHtml(short)}</p>
      <p><a href="/service.php?id=${s.id}" class="details-link">Подробнее</a></p>
    </article>
  `;
}

// Очень простой escape для вставки в HTML
function escapeHtml(str) {
  return String(str)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}
