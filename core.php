<?php
    $allowed_pages=["home","about","services","success-stories","blog", "contact"];

    $page=isset($_GET['page']) ? $_GET['page'] : "home";
    
    if (in_array($page, $allowed_pages)) {
    include "pages/" . $page . ".php";
} else {
    echo "<h2 class='text-red-600 text-center'>Səhifə tapılmadı!</h2>";
}
?>