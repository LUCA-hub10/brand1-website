document.addEventListener("DOMContentLoaded", function () {
  const section = document.querySelector(".best-selling-products");

  if (!section) return;

  section.classList.add("animate");

  const products = section.querySelectorAll("li.product");

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("visible");
          observer.unobserve(entry.target); // animation une seule fois (pro)
        }
      });
    },
    { threshold: 0.2 }
  );

  products.forEach((product) => observer.observe(product));
});