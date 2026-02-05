/*
// =======================================
// Animation texte lettre par lettre avec Anime.js
// =======================================

// Attendre que le DOM soit complètement chargé avant d'exécuter le script
document.addEventListener("DOMContentLoaded", function () {

  // Sélectionner tous les paragraphes <p> avec la classe .ml2 à l'intérieur de .wp-block-cover__inner-container
  const textWrappers = document.querySelectorAll('.wp-block-cover__inner-container p.ml2');

  // Boucler sur chaque paragraphe sélectionné
  textWrappers.forEach(function(textWrapper) {

    // Définir les phrases à afficher (une phrase par ligne)	
    const phrases = [
      "Lightening cream visible",
      "Results in 8 weeks",
      "With 2 applications per day"
    ];

    // Pour chaque phrase :
    // 1. Transformer chaque lettre en <span class='letter'> pour pouvoir l'animer
    // 2. Joindre les phrases avec <br> pour avoir un retour à la ligne
    let html = phrases.map(phrase => {
      return phrase.replace(/\S/g, "<span class='letter'>$&</span>");
    }).join('<br>');

    // Remplacer le contenu du paragraphe par le nouveau HTML avec les spans et les <br>
    textWrapper.innerHTML = html;

    // =======================================
    // Anime.js Timeline pour l'animation
    // =======================================
    anime.timeline({ loop: true }) // boucle infinie
      .add({
        targets: '.ml2 .letter',      // cibler toutes les lettres du paragraphe
        scale: [1.6, 1],             // effet de grossissement -> taille normale
        opacity: [0, 1],             // apparition progressive
        translateZ: 0,               // pour accélération GPU et rendu fluide
        easing: "easeOutCubic",      // type d'animation fluide
        duration: 900,               // durée de l'animation par lettre
        delay: (el, i) => 40 * i    // décalage entre chaque lettre (40ms * index)
      })
      .add({
        targets: '.ml2',             // cibler tout le paragraphe
        opacity: 0,                  // disparition du texte
        duration: 800,               // durée de la disparition
        easing: "easeOutCubic",      // type d'animation fluide
        delay: 1000                  // attendre 1 seconde avant de disparaître
      });

  });

});*/


document.addEventListener("DOMContentLoaded", function () {

  const textWrappers = document.querySelectorAll('.wp-block-cover__inner-container p.ml2');

  textWrappers.forEach(function(textWrapper) {

    // On récupère le HTML
    let html = textWrapper.innerHTML.trim();

    // On remplace <br> par \n pour standardiser
    html = html.replace(/<br\s*\/?>/gi, '\n');

    // On récupère le texte brut
    const text = html.replace(/<\/?[^>]+(>|$)/g, "");

    // On vide le paragraphe
    textWrapper.innerHTML = '';

    // On découpe par lignes
    const lines = text.split('\n');

 lines.forEach((line, lineIndex) => {

  const lineSpan = document.createElement('span');

  // Ajoute la classe ml2-line et une classe spécifique ligne-1, ligne-2, ...
  lineSpan.className = `ml2-line line-${lineIndex + 1}`;

  for (let char of line) {
    const span = document.createElement('span');
    span.className = 'letter';
    span.textContent = char === ' ' ? '\u00A0' : char;
    lineSpan.appendChild(span);
  }

  textWrapper.appendChild(lineSpan);

  // Ajoute <br> entre les lignes sauf après la dernière
  if (lineIndex < lines.length - 1) {
    textWrapper.appendChild(document.createElement('br'));
  }

});


    anime.timeline({ loop: true })
      .add({
        targets: textWrapper.querySelectorAll('.letter'),
        scale: [1.6, 1],
        opacity: [0, 1],
        translateZ: 0,
        easing: "easeOutCubic",
        duration: 900,
        delay: (el, i) => 40 * i
      })
      .add({
        targets: textWrapper,
        opacity: 0,
        duration: 800,
        easing: "easeOutCubic",
        delay: 1000
      });

  });

});