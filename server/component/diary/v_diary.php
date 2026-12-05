<div class="container">
    <div class="row">
        <?php $this->print_nav(); ?>
    </div>
    <div class="card card-body">
        <h1>Naturtagebuch</h1>
    </div>
    <div class="card card-body my-3">
        <img class="img-fluid mx-auto" src="<?php echo $this->router->get_asset_path( "/img/diary_436x433.png" ); ?>" alt="Naturtagebug Lusi Luchs (in Arbeit)" width="400px">
    </div>
    <div class="row">
        <?php $this->print_footer(); ?>
    </div>
</div>
