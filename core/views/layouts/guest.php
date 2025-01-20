<?php
require_once(ROOT_PATH . "core/views/includes/head.php");
require_once(ROOT_PATH . "core/views/includes/guest/header.html");
?>
<main>
    <?php
    require_once(ROOT_PATH . "core/views/pages/guest/" . $route['page'] . "." . $route['pageExtension']);
    ?>
</main>
<?php
require_once(ROOT_PATH . "core/views/includes/footer.html");
require_once(ROOT_PATH . "core/views/includes/foot.html");
?>