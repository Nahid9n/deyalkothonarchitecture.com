<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:team.list')->only('index');
        $this->middleware('permission:team.create')->only('create', 'store');
        $this->middleware('permission:team.edit')->only('edit', 'update', 'status');
        $this->middleware('permission:team.delete')->only('destroy');
    }

    public function index()
    {
        $teams = Team::orderBy('sort_order')->orderBy('id')->paginate(20);

        return view('backEnd.team.index', compact('teams'));
    }

    public function create()
    {
        return view('backEnd.team.form', ['team' => new Team(['status' => 1, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        if ($request->hasFile('image')) {
            $data['image'] = ImageUpload::upload($request->file('image'), 'uploads/team');
        }
        Team::create($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member added.');
    }

    public function edit($id)
    {
        return view('backEnd.team.form', ['team' => Team::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            $data['image'] = ImageUpload::upload($request->file('image'), 'uploads/team', null, null, $team->image);
        }
        $team->update($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated.');
    }

    public function status($id)
    {
        $team = Team::findOrFail($id);
        $team->update(['status' => ! $team->status]);

        return back()->with('success', 'Status updated.');
    }

    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        if ($team->image && is_file(public_path($team->image))) {
            unlink(public_path($team->image));
        }
        $team->delete();

        return back()->with('success', 'Team member deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'designation' => 'required|string|max:120',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'location' => 'nullable|string|max:255',
            'working_hours' => 'nullable|string|max:255',
            'facebook' => 'nullable|url:http,https|max:255',
            'instagram' => 'nullable|url:http,https|max:255',
            'linkedin' => 'nullable|url:http,https|max:255',
            'dribbble' => 'nullable|url:http,https|max:255',
            'about' => 'nullable|string|max:5000',
            'expertise' => 'nullable|string|max:5000',
            'skills' => 'nullable|string|max:1000',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|boolean',
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        // Bangla name e slug faka hole 'member'
        $base = Str::slug($name) ?: 'member';
        $slug = $base;
        for ($i = 2; Team::where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }
}
