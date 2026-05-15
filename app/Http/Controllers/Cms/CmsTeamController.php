<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class CmsTeamController extends Controller
{
    public function index()
    {
        return view('cms.team.index', ['members' => TeamMember::ordered()->get()]);
    }

    public function create()
    {
        return view('cms.team.form', ['member' => new TeamMember()]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'name' => 'required|max:255',
            'role' => 'required|max:255',
            'bio' => 'nullable',
            'phone' => 'nullable|max:20',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:aktif,pensiun,tidak_aktif',
            'ordination_date' => 'nullable|date',
            'retirement_date' => 'nullable|date',
            'photo' => 'nullable|image|max:2048',
        ]);
        $v['is_active'] = $v['status'] === 'aktif';
        $v['sort_order'] = TeamMember::max('sort_order') + 1;
        if ($request->hasFile('photo')) {
            $v['photo'] = \App\Models\Media::storeAndRegister($request->file('photo'), 'team', 'public');
        }
        TeamMember::create($v);
        return redirect()->route('cms.team.index')->with('success', 'Anggota tim berhasil ditambahkan.');
    }

    public function edit(TeamMember $team)
    {
        return view('cms.team.form', ['member' => $team]);
    }

    public function update(Request $request, TeamMember $team)
    {
        $v = $request->validate([
            'name' => 'required|max:255',
            'role' => 'required|max:255',
            'bio' => 'nullable',
            'phone' => 'nullable|max:20',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:aktif,pensiun,tidak_aktif',
            'ordination_date' => 'nullable|date',
            'retirement_date' => 'nullable|date',
            'photo' => 'nullable|image|max:2048',
        ]);
        $v['is_active'] = $v['status'] === 'aktif';
        if ($request->hasFile('photo')) {
            $v['photo'] = \App\Models\Media::storeAndRegister($request->file('photo'), 'team', 'public');
        }
        $team->update($v);
        return redirect()->route('cms.team.index')->with('success', 'Anggota tim berhasil diperbarui.');
    }

    public function destroy(TeamMember $team)
    {
        $team->delete();
        return redirect()->route('cms.team.index')->with('success', 'Anggota tim berhasil dihapus.');
    }
}
