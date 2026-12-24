<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(string $module)
    {
        $config = config("modules.$module");
        $items = $config['model']::latest('id')->paginate(10);
        return view('admin.index', compact('module', 'config', 'items'));
    }

    public function form(string $module, ?int $id = null)
    {
        $config = config("modules.$module");
        $item = $id ? $config['model']::findOrFail($id) : new $config['model'];
        return view('admin.form', compact('module', 'config', 'item'));
    }

    public function save(Request $request, string $module, ?int $id = null)
    {
        $config = config("modules.$module");
        $item = $id ? $config['model']::findOrFail($id) : new $config['model'];
        $rules = $config['fields'];

        if ($module === 'users') {
            $rules['email'] = ['required', 'email', Rule::unique('users')->ignore($id)];
            if ($id) $rules['password'] = 'nullable|min:8';
        }
        if ($module === 'settings') {
            $rules['name'] = ['required', 'in:sambutan,visi,misi', Rule::unique('settings')->ignore($id)];
        }

        $data = $request->validate($rules);
        if (empty($data['password'])) unset($data['password']);

        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store($module, config('filesystems.default'));
            if ($item->image) Storage::delete($item->image);
        }

        // slug unik untuk konten publik
        if (in_array($module, ['posts', 'announcements', 'jobs']) && ! $item->exists) {
            $base = $slug = Str::slug($data['title']) ?: 'konten';
            for ($i = 2; $config['model']::where('slug', $slug)->exists(); $i++) $slug = "$base-$i";
            $data['slug'] = $slug;
        }

        $item->fill($data)->save();
        return redirect()->route('admin.index', $module)->with('ok', 'Data disimpan.');
    }

    public function destroy(Request $request, string $module, int $id)
    {
        $item = config("modules.$module")['model']::findOrFail($id);
        abort_if($module === 'users' && $item->id === $request->user()->id, 422, 'Tidak bisa menghapus akun sendiri.');
        if ($item->image) Storage::delete($item->image);
        $item->delete();
        return back()->with('ok', 'Data dihapus.');
    }
}
