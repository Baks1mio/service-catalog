<?php include __DIR__ . '/header.php'; ?>

  <a href="/">← назад к списку</a>
  <div id="service-detail"></div>

  <section class="contact">
    <h3>Оставить заявку на эту услугу</h3>
    <form id="request-form-detail">
      <input type="hidden" name="service_id" id="request-service-id-detail" value="">
      <label>
        Имя:<br>
        <input type="text" name="name" id="request-name-detail" required>
      </label><br>
      <label>
        Телефон или email:<br>
        <input type="text" name="contact" id="request-contact-detail" required>
      </label><br>
      <button type="submit">Отправить</button>
      <div id="request-feedback-detail" role="status"></div>
    </form>
  </section>

<?php include __DIR__ . '/footer.php'; ?>
