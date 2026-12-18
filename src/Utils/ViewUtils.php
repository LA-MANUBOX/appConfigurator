<?php 
namespace manubox\Utils;

class ViewUtils 
{
    public static function renderViews(string $template, array $data=[]) 
    {
        extract($data);
        ob_start();
        require DOCUMENT_ROOT . '/templates/' . $template . '.php';
        $main = ob_get_clean();
        require DOCUMENT_ROOT . '/templates/default.php';
    }
}