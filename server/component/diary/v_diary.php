<div class="container">
    <div class="row">
        <?php $this->print_nav(); ?>
    </div>
    <div class="card card-body">
        <div class="d-flex align-items-center justify-content-between">
            <h1>Naturtagebuch</h1>
            <a href="https://pixelfed.art/LusiLuchs" target="_blank" class="footer-icon-link text-dark">
                <div class="footer-icon footer-icon-pixelfed m-auto"></div>
            </a>
        </div>
    </div>
    <div class="card card-body my-3">
        <img class="img-fluid mx-auto" src="<?php echo $this->router->get_asset_path( "/img/diary.svg" ); ?>" alt="Naturtagebug Lusi Luchs (in Arbeit)" width="600px">
    </div>
    <div class="row">
        <?php $this->print_footer(); ?>
    </div>
</div>
