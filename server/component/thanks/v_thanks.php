<div class="container-fluid">
    <div class="row">
        <?php $this->print_nav(); ?>
    </div>
    <div class="row">
        <div class="container">
            <div class="row row-eq-height">
                <div class="col pr-md-0 d-flex">
                    <div class="card w-100">
                        <div class="card-body">
                            <h1>Vielen Dank!</h1>
                            <?php $this->print_paypal(); ?>
                            <?php $this->print_bill(); ?>
                            <?php $this->print_vaucher(); ?>
                            <?php $this->print_order(); ?>
                        </div>
                    </div>
                </div>
                <div class="col-auto d-none d-md-flex">
                    <div class="card">
                        <div class="card-body d-flex">
                            <img
                                class="align-self-center"
                                src="<?php echo $this->router->get_asset_path("/img/danke.png"); ?>"
                                alt="Capsella Pflanze als Herz" height="150" width="150"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <?php $this->print_footer(); ?>
    </div>
</div>

