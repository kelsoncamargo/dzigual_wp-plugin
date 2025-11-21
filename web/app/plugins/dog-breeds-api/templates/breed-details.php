<div class="breed-details">
  <h2><?php echo esc_html($data['breed'] ?? 'Raça desconhecida'); ?></h2>
  <?php if (isset($data['imgUrl'])): ?>
    <img src="<?php echo esc_url($data['imgUrl']); ?>" alt="<?php echo esc_attr($data['breed']); ?>">
  <?php endif; ?>
  <ul class="dog-breeds-list">
    <?php
    $items = $data['countries'] ?? [];
    if (empty($items)) {
      echo '<li>Nehuma linhagem de raça encontrada</li>';
    } else {
      echo '<h4>linhagem de raça</h4>';
      foreach ($items as $item):
        $breedCountry = esc_html($item);
        $breedId = esc_attr($item);
    ?>
        <li data-breed="<?php echo $breedId; ?>"><?php echo $breedCountry; ?></li>
      <?php endforeach; ?>
    <?php } ?>
  </ul>
  <button id="back-to-list">Voltar à lista</button>
</div>