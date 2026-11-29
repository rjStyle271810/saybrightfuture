<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ModuleManager;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $definitions = ModuleManager::definitions();
        $states = ModuleManager::all();

        return view('admin.modules.index', compact('definitions', 'states'));
    }

    public function update(Request $request)
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $input = $request->input('modules', []);
        ModuleManager::save(is_array($input) ? $input : []);

        return redirect()->route('admin.modules.index')->with('success', 'Module settings updated.');
    }
}
