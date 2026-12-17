<?php

namespace Box\Utils;

class ViewsUtil {

    public static function renderView(string $template, array $data = [])
    {
        extract($data);
        ob_start();
        require DOCUMENT_ROOT . '/templates/' . $template . '.php';
        $main = ob_get_clean();
        require DOCUMENT_ROOT . '/templates/default.php';
    }

}