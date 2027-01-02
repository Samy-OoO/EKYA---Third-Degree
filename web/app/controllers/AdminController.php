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

    public function organisations()
    {
        $organisations = Organisation::all();
        $this->view('admin/organisations', compact('organisations'));
    }

    public function createOrganisation()
    {
        $v = new Validator($_POST);
        $v->required('name', 'Name')->maxLength('name', 'Name', 150)->in('type', 'type', ['ngo', 'club', 'ward']);
        if ($v->fails()) {
            $this->back($v->errors(), '/admin/organisations');
        }
        Organisation::create(trim($_POST['name']), $_POST['type'], trim($_POST['contact'] ?? ''));
        Audit::log('organisation_created');
        flash('success', 'Organisation added.');
        redirect('/admin/organisations');
    }

    public function verifyOrganisation($id)
    {
        Organisation::setVerified($id, ($_POST['verified'] ?? '0') === '1');
        Audit::log('organisation_verified', 'organisation', $id);
        redirect('/admin/organisations');
    }
}
