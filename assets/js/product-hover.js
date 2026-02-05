document.addEventListener("DOMContentLoaded", () => {

  document.querySelectorAll(".wc-block-product").forEach(product => {

    const imageContainer = product.querySelector(".wc-block-components-product-image");
    const link = imageContainer?.querySelector("a");

    if (!imageContainer || !link) return;

    fetch(link.href)
      .then(res => res.text())
      .then(html => {

        const parser = new DOMParser();
        const doc = parser.parseFromString(html, "text/html");

        // 2ème image de la galerie produit
        const galleryImages = doc.querySelectorAll(
          ".woocommerce-product-gallery__image img"
        );

        if (galleryImages.length < 2) return;

        const secondImage = galleryImages[1].getAttribute("src");

        const hoverImg = document.createElement("img");
        hoverImg.src = secondImage;
        hoverImg.className = "wc-product-hover-image";

        imageContainer.appendChild(hoverImg);
      });

  });

});