<?php
class AdminController extends Controller
{
    public function users()
    {
        $users = User::all();
        $organisations = Organisation::all();
        $this->view('admin/users', compact('users', 'organisations'));
    }

    public function updateUser($id)
    {
        // an admin must not lock themselves out by mistake
        if ($id === Auth::id()) {
            flash('error', 'You cannot change your own account here.');
            redirect('/admin');
        }
        $role = in_array($_POST['role'] ?? '', User::ROLES) ? $_POST['role'] : 'reporter';
        User::update($id, $role, isset($_POST['is_active']) ? 1 : 0, (int)($_POST['organisation_id'] ?? 0));
        Audit::log('user_updated', 'user', $id);
        flash('success', 'User updated.');
        redirect('/admin');
    }
}
