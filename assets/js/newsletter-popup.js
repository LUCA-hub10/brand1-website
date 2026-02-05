document.addEventListener("DOMContentLoaded", function() {

    const popupHTML = `
      <div id="newsletterPopup">
        <div class="popup-content">
          <span class="close">&times;</span>
          <h2>NEWSLETTER VERYDERM</h2>
          <p>La vie de votre peau sensible 2 à 3 fois par mois.</p>
          <form id="newsletterForm">
          <label for="newsletter_email">*Adresse e-mail (ex: name@emailaddress.com)</label>
<input type="email "id="newsletter_email" name="newsletter_email" placeholder="Votre e-mail" required>
            <label><input type="checkbox" name="age_confirm" required> Je confirme avoir 16 ans ou plus.</label>

            <label>
              <input type="checkbox" name="consent" required> Oui, j'accepte de recevoir des communications de la marque VeryDerm et que mes données soient utilisées selon la politique de confidentialité.
            </label>

            <button type="submit">S'inscrire</button>
          </form>
          <div id="newsletterMessage"></div>
        </div>
      </div>
    `;
    document.body.insertAdjacentHTML('beforeend', popupHTML);

    const popup = document.getElementById('newsletterPopup');
    const closeBtn = popup.querySelector('.close');
    const newsletterForm = document.getElementById('newsletterForm');
    const messageDiv = document.getElementById('newsletterMessage');

    const newsletterButtons = document.querySelectorAll('.newsletterButton');

    newsletterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            popup.style.display = 'flex';
        });
    });

    closeBtn.addEventListener('click', () => {
        popup.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
        if (e.target === popup) popup.style.display = 'none';
    });

    newsletterForm.addEventListener('submit', function(e){
        e.preventDefault();

        const formData = new FormData(newsletterForm);
        formData.append('action', 'send_newsletter');

        fetch('https://veryderm.ch/wp-admin/admin-ajax.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            messageDiv.textContent = data;
            newsletterForm.reset();
        })
        .catch(err => {
            messageDiv.textContent = "Erreur, réessayez plus tard.";
        });
    });

});