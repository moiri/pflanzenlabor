<a
    href="<?php echo $url; ?>"
    rel="noopener noreferrer"
    target="_blank"
>
    <?php echo $label; ?>
    <img
        class="ms-2"
        src="<?php echo $this->router->get_asset_path( "/img/footer/link.png" ); ?>"
        alt="Open Link in new tab" height="15px"
    />
</a>
