/**
 * @description Initializes real-time search, pagination, and breed details click events for dog breeds list.
 *
 * - Listens for 'keyup' on #breed-search for filtering.
 * - Handles clicks on .pagination a for AJAX pagination.
 * - Handles clicks on .dog-breeds-list li for AJAX breed details.
 * - Handles #back-to-list for returning to list.
 *
 * @requires jQuery
 */
jQuery(document).ready(function ($) {
  if (typeof dogBreedsApi === 'undefined') {
    console.error('dogBreedsApi não definido - verifique wp_localize_script');
    return;
  }

  // Busca real-time (já funciona)
  $(document).on('keyup', '#breed-search', function () {
    const inputUser = $(this).val().toLowerCase();
    $('.dog-breeds-list li').each(function () {
      const breedText = $(this).text().toLowerCase();
      $(this).toggle(breedText.includes(inputUser));
    });
  });

  // Paginação via AJAX
  $(document).on('click', '.pagination a', function (e) {
    e.preventDefault();
    console.log('Clique em paginação detectado');
    const page = $(this).data('page');
    const limit = $(this).data('limit') || 20;
    fetchBreeds({ page, limit });
  });

  // Clique em item para detalhes via AJAX
  $(document).on('click', '.dog-breeds-list li', function () {
    console.log('Clique em item detectado');
    const breed = $(this).data('breed');
    const data = fetchBreeds({ breed });
    console.log(data)
  });

  // Voltar à lista nos detalhes
  $(document).on('click', '#back-to-list', function () {
    console.log('Clique em voltar detectado');
    fetchBreeds({ page: 1, limit: 20 });
  });

  // Função helper para AJAX
  function fetchBreeds(params) {
    console.log('Enviando AJAX com params:', params);
    $.ajax({
      url: dogBreedsApi.ajax_url,
      type: 'POST',
      data: {
        action: 'fetch_dog_breeds',
        nonce: dogBreedsApi.nonce,
        page: params.page || 1,
        limit: params.limit || 20,
        breed: params.breed || ''
      },
      success: function (response) {
        console.log('Resposta AJAX crua:', response);
        if (typeof response === 'object' && response !== null && response.success) {
          $('.dog-breeds-container').html(response.data.html);
        } else {
          console.error('Resposta inválida ou erro:', response);
        }
      },
      error: function (xhr, status, error) {
        console.error('Erro AJAX:', status, error, 'Resposta do servidor:', xhr.responseText);
      }
    });
  }
});