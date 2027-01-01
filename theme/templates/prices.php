<?php // Цены /price/: таблицы «от» по всем категориям. ?>
<section class="section">
  <div class="wrap">
    <h1 class="page-title">Цены на услуги мастера в Минске</h1>
    <p class="section__note">Цены «от» — точную стоимость мастер называет до начала работ. Выезд при заказе работ бесплатный.</p>
    <?php foreach ($groups as $g): ?>
    <div class="section__head" style="margin-top:24px">
      <h2 class="section__title"><?= e($g['cat']['name']) ?></h2>
      <a class="section__all" href="/<?= e($g['cat']['slug']) ?>/">Подробнее →</a>
    </div>
    <div class="panel">
      <table class="price-table">
        <thead><tr><th>Услуга</th><th>Цена</th></tr></thead>
        <tbody>
          <?php foreach ($g['services'] as $s): ?>
          <tr>
            <td><a href="<?= e($s['url']) ?>"><?= e($s['title']) ?></a></td>
            <td><?= e(site_price_label($s)) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endforeach; ?>
  </div>
</section>