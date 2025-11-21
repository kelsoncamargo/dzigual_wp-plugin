<div class="dog-breeds-container">
  <input type="text" id="breed-search" placeholder="Pesquisar raça...">
  <ul class="dog-breeds-list">
    <?php
    $items = $data['items'] ?? [];
    if (empty($items)) {
      echo '<li>Nenhuma raça encontrada.</li>';
    } else {
      foreach ($items as $item):
        $breedName = esc_html($item);
        $breedId = esc_attr($item);
    ?>
        <li data-breed="<?php echo $breedId; ?>"><?php echo $breedName; ?></li>
      <?php endforeach; ?>
    <?php } ?>
  </ul>
  <?php if ($total > $limit): ?>
    <?php $totalPages = ceil($total / $limit); ?>
    <div class="pagination">
      <?php if ($page > 1): ?>
        <a href="#" data-page="<?php echo $page - 1; ?>" data-limit="<?php echo $limit; ?>">Anterior</a>
      <?php endif; ?>
      Página <?php echo $page; ?> de <?php echo $totalPages; ?>
      <?php if ($page < $totalPages): ?>
        <a href="#" data-page="<?php echo $page + 1; ?>" data-limit="<?php echo $limit; ?>">Próximo</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>