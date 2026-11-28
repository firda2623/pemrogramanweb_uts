<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index()
    {
        return view('members.index', ['members' => Member::orderBy('id')->get()]);
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('members', 'public');
        }

        Member::create($data);

        return redirect()->route('home')->with('success', 'Anggota baru berhasil ditambahkan 🎉');
    }

    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }
            $data['photo'] = $request->file('photo')->store('members', 'public');
        }

        $member->update($data);

        return redirect()->route('members.show', $member)->with('success', 'Biodata berhasil diperbarui ✨');
    }

    public function destroy(Member $member)
    {
        if ($member->photo) {
            Storage::disk('public')->delete($member->photo);
        }
        $member->delete();

        return redirect()->route('home')->with('success', 'Anggota berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:120'],
            'nim'           => ['required', 'string', 'max:30'],
            'position'      => ['required', 'string', 'max:50'],
            'study_program' => ['required', 'string', 'max:100'],
            'class_name'    => ['required', 'string', 'max:50'],
            'description'   => ['required', 'string', 'max:500'],
            'about'         => ['nullable', 'string', 'max:1000'],
            'tasks'         => ['nullable', 'string', 'max:1500'],
            'hobby'         => ['nullable', 'string', 'max:150'],
            'motto'         => ['nullable', 'string', 'max:200'],
            'fun_fact'      => ['nullable', 'string', 'max:250'],
            'photo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($data['photo']);

        return $data;
    }
}
