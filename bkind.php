<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kerala Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    @media (max-width: 576px) {
      .modal-dialog {
        max-width: 100%;
        margin: 0;
      }
      .modal-content {
        border-radius: 0;
      }
      #related-images-container img {
        max-height: 250px;
        object-fit: cover;
      }
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <div class="row g-4">

    <!-- Card: Black Pepper -->
    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
      <div class="rounded position-relative fruite-item">
        <div class="fruite-img">
          <img
            src="img/pepper.jpg"
            class="img-fluid w-100 rounded-top open-related"
            alt="Black Pepper"
            data-related='["img/ginger.jpg", "img/pepper2.jpg", "img/pepper3.jpg", "img/pepper4.jpg"]'
            style="height: 250px; object-fit: cover;"
          />
        </div>
        <div class="p-4 border border-secondary border-top-0 rounded-bottom">
          <h4>Black Pepper</h4>
          <p>Spice up your meals with bold, handpicked black pepper straight from Kerala's Western Ghats.</p>
        </div>
      </div>
    </div>

    <!-- Card: Pure Turmeric -->
    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
      <div class="rounded position-relative fruite-item">
        <div class="fruite-img">
          <img
            src="img/termuric.jpg"
            class="img-fluid w-100 rounded-top open-related"
            alt="Pure Turmeric"
            data-related='["img/turmeric1.jpg", "img/turmeric2.jpg", "img/turmeric3.jpg", "img/turmeric4.jpg"]'
            style="height: 250px; object-fit: cover;"
          />
        </div>
        <div class="p-4 border border-secondary border-top-0 rounded-bottom">
          <h4>Pure Turmeric</h4>
          <p>Bright, earthy turmeric from Kerala, known for its purity, color and medicinal properties.</p>
        </div>
      </div>
    </div>

    <!-- Card: Kerala Coffee -->
    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
      <div class="rounded position-relative fruite-item">
        <div class="fruite-img">
          <img
            src="img/WhatsApp Image 2025-04-24 at 18.55.32_dbabc521.jpg"
            class="img-fluid w-100 rounded-top open-related"
            alt="Kerala Coffee"
            data-related='["img/ginger.jpg", "img/coffee2.jpg", "img/coffee3.jpg", "img/coffee4.jpg"]'
            style="height: 250px; object-fit: cover;"
          />
        </div>
        <div class="p-4 border border-secondary border-top-0 rounded-bottom">
          <h4>Kerala Coffee</h4>
          <p>Aromatic and full-bodied, this traditional Kerala coffee delivers a rich and robust brew.</p>
        </div>
      </div>
    </div>

    <!-- Card: Kerala Matta Rice -->
    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
      <div class="rounded position-relative fruite-item">
        <div class="fruite-img">
          <img
            src="img/kerala_matta_rice.jpg"
            class="img-fluid w-100 rounded-top open-related"
            alt="Matta Rice"
            data-related='["img/rice1.jpg", "img/rice2.jpg", "img/rice3.jpg", "img/rice4.jpg"]'
            style="height: 250px; object-fit: cover;"
          />
        </div>
        <div class="p-4 border border-secondary border-top-0 rounded-bottom">
          <h4>Kerala Matta Rice</h4>
          <p>Nutty and wholesome, Kerala Matta Rice is a staple grain packed with nutrients and flavor.</p>
        </div>
      </div>
    </div>

    <!-- Card: Kerala Tamarind -->
    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
      <div class="rounded position-relative fruite-item">
        <div class="fruite-img">
          <img
            src="img/TAMARIND.jpg"
            class="img-fluid w-100 rounded-top open-related"
            alt="Tamarind"
            data-related='["img/tamarind1.jpg", "img/tamarind2.jpg", "img/tamarind3.jpg", "img/tamarind4.jpg"]'
            style="height: 250px; object-fit: cover;"
          />
        </div>
        <div class="p-4 border border-secondary border-top-0 rounded-bottom">
          <h4>Kerala Tamarind</h4>
          <p>Adds a tangy twist to your dishes with the authentic sourness of sun-dried Kerala tamarind.</p>
        </div>
      </div>
    </div>

    <!-- Card: Kerala Ginger -->
    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
      <div class="rounded position-relative fruite-item">
        <div class="fruite-img">
          <img
            src="img/ginger.jpg"
            class="img-fluid w-100 rounded-top open-related"
            alt="Ginger"
            data-related='["img/ginger1.jpg", "img/ginger2.jpg", "img/ginger3.jpg", "img/ginger4.jpg"]'
            style="height: 250px; object-fit: cover;"
          />
        </div>
        <div class="p-4 border border-secondary border-top-0 rounded-bottom">
          <h4>Kerala Ginger</h4>
          <p>Bold, aromatic ginger sourced from Kerala's fertile hills for rich flavor and health benefits.</p>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="relatedImagesModal" tabindex="-1" aria-labelledby="relatedImagesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Related Images</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="container-fluid">
          <div class="row g-2" id="related-images-container"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.querySelectorAll('.open-related').forEach(img => {
    img.addEventListener('click', () => {
      const relatedImages = JSON.parse(img.getAttribute('data-related') || '[]');
      const container = document.getElementById('related-images-container');
      container.innerHTML = '';

      relatedImages.forEach(src => {
        const col = document.createElement('div');
        col.className = 'col-6 col-xl-3';
        col.innerHTML = `<img src="${src}" class="img-fluid w-100 rounded" alt="Related">`;
        container.appendChild(col);
      });

      const modal = new bootstrap.Modal(document.getElementById('relatedImagesModal'));
      modal.show();
    });
  });
</script>

</body>
</html>
