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
        unset($_SESSION['old']);
    }

    // go back to the form: show the errors and keep what the user typed (but never the password)
    protected function back($errors = [], $path = null)
    {
        foreach ($errors as $error) {
            flash('error', $error);
        }
        $_SESSION['old'] = $_POST;
        unset($_SESSION['old']['password'], $_SESSION['old']['_csrf']);
        redirect($path ?? request_path());
    }
}
