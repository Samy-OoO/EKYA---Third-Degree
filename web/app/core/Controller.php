<?php
// Parent class for all controllers.
class Controller
{
    // show a view inside the main layout
    protected function view($name, $data = [])
    {
        extract($data);
        $user = Auth::user();
        ob_start();
        require APP_DIR . "/views/$name.php";
        $content = ob_get_clean();
        require APP_DIR . '/views/layout.php';
    }
}
