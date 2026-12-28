<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends AdminCrudController
{
    protected string $model = User::class;

    protected string $request = UserRequest::class;

    protected string $routeName = 'admin.users';

    protected string $title = 'Pengguna';

    protected string $description = 'Daftar akun admin dan editor portal.';

    protected array $searchable = ['name', 'email', 'role'];

    protected array $orderBy = ['name' => 'asc'];

    protected array $columns = [
        ['label' => 'Nama', 'key' => 'name', 'type' => 'title'],
        ['label' => 'Email', 'key' => 'email'],
        ['label' => 'Peran', 'key' => 'role', 'type' => 'badge'],
    ];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
        ['name' => 'role', 'label' => 'Peran', 'type' => 'select', 'required' => true, 'options' => ['admin' => 'Admin', 'editor' => 'Editor']],
        ['name' => 'password', 'label' => 'Kata Sandi', 'type' => 'password', 'required' => false, 'hint' => 'Minimal 8 karakter. Kosongkan saat mengubah data jika tidak ingin mengganti kata sandi.'],
        ['name' => 'password_confirmation', 'label' => 'Konfirmasi Kata Sandi', 'type' => 'password', 'required' => false],
    ];

    protected array $detailFields = [
        'name' => 'Nama',
        'email' => 'Email',
        'role' => 'Peran',
    ];

    public function update(Request $request, int|string $record): RedirectResponse
    {
        $user = $this->findRecord($record);
        $this->authorize('update', $user);

        if ($user->isAdmin() && $request->input('role') !== User::ROLE_ADMIN && User::query()->where('role', User::ROLE_ADMIN)->count() <= 1) {
            return redirect()->route($this->routeName.'.index')
                ->with('error', 'Minimal harus tersisa satu akun administrator.');
        }

        return parent::update($request, $record);
    }

    public function destroy(int|string $record): RedirectResponse
    {
        $user = $this->findRecord($record);
        $this->authorize('delete', $user);

        if ($user->is(auth()->user())) {
            return redirect()->route($this->routeName.'.index')
                ->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        if ($user->isAdmin() && User::query()->where('role', User::ROLE_ADMIN)->count() <= 1) {
            return redirect()->route($this->routeName.'.index')
                ->with('error', 'Minimal harus tersisa satu akun administrator.');
        }

        return parent::destroy($record);
    }
}
