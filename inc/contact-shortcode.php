<?php
// Shortcode VeryDerm Contact
function veryderm_contact_shortcode() {
    ob_start();
    ?>
    <section class="contact_us">
        <div class="container">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <div class="contact_inner">
                        <div class="row">
                            <div class="col-md-10">
                                <div class="contact_form_inner">
                                    <div class="contact_field">
                                        <h3>Get in touch</h3>
                                        <p>Feel free to contact us any time. We will get back to you as soon as we can!</p>
                                        <form method="post">
                                            <input type="text" name="name" class="form-control" placeholder="Name" required>
                                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                                            <textarea name="message" class="form-control" placeholder="Message" required></textarea>
                                            <button type="submit" class="contact_form_submit">Send</button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="right_conatct_social_icon d-flex align-items-end">
                                    <div class="socil_item_inner d-flex flex-column">
                                        <li><a href="#"><i class="fab fa-facebook-square"></i></a></li>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="contact_info_sec">
                            <h4>Contact Info</h4>
                            <div class="d-flex info_single align-items-center">
                                <i class="fas fa-headset"></i>
                                <span>+216 XX XXX XXX</span>
                            </div>
                            <div class="d-flex info_single align-items-center">
                                <i class="fas fa-envelope-open-text"></i>
                                <span>contact@veryderm.ch</span>
                            </div>
                            <div class="d-flex info_single align-items-center">
                                <i class="fas fa-map-marked-alt"></i>
                                <span>Tunisie / Suisse</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="map_sec">
        <div class="container">
            <div class="map_inner">
                <h4>Find us on Google Map</h4>
                <p>Our location on the map</p>
                <div class="map_bind">
                    <iframe src="https://www.google.com/maps/embed?pb=..." width="100%" height="450" style="border:0;" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('veryderm_contact', 'veryderm_contact_shortcode');