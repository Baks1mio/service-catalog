<?php include __DIR__ . '/header.php'; ?>

  <h2>Услуги</h2>

  <div id="services-list" class="cards"></div>

  <section class="contact">
    <h3>Оставить заявку</h3>
    <form id="request-form">
      <input type="hidden" name="service_id" id="request-service-id" value="">
      <label>
        Имя:<br>
        <input type="text" name="name" id="request-name" required>
      </label><br>
      <label>
        Телефон или email:<br>
        <input type="text" name="contact" id="request-contact" required>
      </label><br>
      <button type="submit">Отправить</button>
      <div id="request-feedback" role="status"></div>
    </form>
  </section>

<?php include __DIR__ . '/footer.php'; ?>
