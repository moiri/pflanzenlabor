<div class="container">
    <div class="row">
        <?php $this->print_nav(); ?>
    </div>
    <div class="card">
        <div class="card-body">
            <h1>Impressum</h1>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-lg-7">
            <img class="img-fluid" src="<?php echo $this->router->get_asset_path("/img/logo.svg"); ?>" alt="Logo Pflanzenlabor">
        </div>
        <div class="col-lg-5 mt-lg-0 mt-3">
            <div class="card">
                <div class="card-body">
                    <p>Giovina Nicolai</br>Lochbachstrasse 40</br>3414 Oberburg</br>Schweiz</p>
                    <p class="mb-0">info@pflanzenlabor.ch</br>+41 79 636 10 57</p>
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-md-3 col-lg-2">Logo</dt>
                <dd class="col-md-9 col-lg-10">
                    Luca Nicolai,
                    <?php $this->print_external_link(
                        "opak – grafik &amp; illustration",
                        "http://www.opak.cc"
                    ); ?>
                </dd>
                <dt class="col-md-3 col-lg-2">Webseite</dt>
                <dd class="col-md-9 col-lg-10">Simon Maurer</dd>
                <dt class="col-md-3 col-lg-2">Illustrationen</dt>
                <dd class="col-md-9 col-lg-10">Giovina Nicolai</dd>
                <dt class="col-md-3 col-lg-2">Disclaimer</dt>
                <dd class="col-md-9 col-lg-10 mb-0">
                    <?php $this->print_external_link(
                        "Impressum-Generator",
                        "http://www.bag.ch/impressum-generator"
                    ); ?>
                    und
                    <?php $this->print_external_link(
                        "Creative Commons",
                        "http://creativecommons.org"
                    ); ?>
                </dd>
                <dt class="col-md-3 col-lg-2">Bankangaben</dt>
                <dd class="col-md-9 col-lg-10">
                    <p class="mb-0">Alternative Bank Schweiz AG,46 Olten 1 Fächer</br>IBAN: CH08 0839 0036 2845 1000 5</br>Konto Nr: 46-110-7</p>
                </dd>
            </dl>
        </div>
    </div>
    <div class="card mt-3">
        <div class="card-body">
            <p>Die Webseite verwendet folgende <a href="https://de.wikipedia.org/wiki/Free/Libre_Open_Source_Software" target="_blank">FLOSS</a> Projekte:</p>
            <table class="table table-responsive-sm mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Version</th>
                        <th>Lizenz</th>
                        <th>Kommentar</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <?php $this->print_external_link(
                                "Altorouter",
                                "https://dannyvankooten.github.io/AltoRouter/"
                            ); ?>
                        </td>
                        <td>2.0.3</td>
                        <td>
                            <?php $this->print_external_link(
                                "MIT",
                                "https://tldrlegal.com/license/mit-license"
                            ); ?>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            <?php $this->print_external_link(
                                "Bootstrap",
                                "https://getbootstrap.com/"
                            ); ?>
                        </td>
                        <td>4.0.0</td>
                        <td>
                            <?php $this->print_external_link(
                                "MIT",
                                "https://tldrlegal.com/license/mit-license"
                            ); ?>
                        </td>
                        <td>
                            <?php $this->print_external_link(
                                "Browser Support",
                                "https://getbootstrap.com/docs/4.0/getting-started/browsers-devices/"
                            ); ?>,
                            <?php $this->print_external_link(
                                "License Details",
                                "https://getbootstrap.com/docs/4.0/about/license/"
                            ); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <?php $this->print_external_link(
                                "jQuery",
                                "https://jquery.com/"
                            ); ?>
                        </td>
                        <td>3.3.1</td>
                        <td>
                            <?php $this->print_external_link(
                                "MIT",
                                "https://tldrlegal.com/license/mit-license"
                            ); ?>
                        </td>
                        <td>
                            <?php $this->print_external_link(
                                "Browser Support",
                                "https://jquery.com/browser-support/"
                            ); ?>,
                            <?php $this->print_external_link(
                                "License Details",
                                "https://jquery.org/license/"
                            ); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <?php $this->print_external_link(
                                "Parsedown",
                                "https://github.com/erusev/parsedown"
                            ); ?>
                        </td>
                        <td>1.8.0</td>
                        <td>
                            <?php $this->print_external_link(
                                "MIT",
                                "https://tldrlegal.com/license/mit-license"
                            ); ?>
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            <?php $this->print_external_link(
                                "PHPMailer",
                                "https://github.com/phpmailer/phpmailer"
                            ); ?>
                        </td>
                        <td>7.2.0</td>
                        <td>
                            <?php $this->print_external_link(
                                "LGPL-2.1",
                                "https://www.gnu.org/licenses/old-licenses/lgpl-2.1.html"
                            ); ?>
                        </td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="row mt-3">
        <?php $this->print_footer(); ?>
    </div>
</div>
