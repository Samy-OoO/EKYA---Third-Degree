<?php
class HomeController extends Controller
{
    public function index()
    {
        $this->view('home');
    }

    // anyone with a reference number can see the status (no personal details shown)
    public function track()
    {
        $ref = trim($_GET['ref'] ?? '');
        $incident = null;
        $history = [];
        if ($ref !== '') {
            $id = (int)preg_replace('/\D/', '', $ref);
            $incident = Incident::find($id);
            if ($incident) {
                $history = Incident::history($id);
            } else {
                flash('error', 'No report found with that reference.');
            }
        }
        $this->view('track', compact('ref', 'incident', 'history'));
    }
}
