<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ClientProject;
use Illuminate\Http\Request;
class ClientProjectController extends Controller
{
    public function index(Request $request) {
        return view('backEnd.client.index', [
            'projects' => ClientProject::orderBy('serial')->latest()->paginate(20),
            'edit' => $request->edit ? ClientProject::findOrFail($request->edit) : null,
        ]);
    }
    public function save(Request $request, $id = null) {
        $project = $id ? ClientProject::findOrFail($id) : new ClientProject;
        $data = $request->validate([
            'client_name'=>'required|max:255', 'title'=>'required|max:255',
            'image'=>($id ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:4096',
            'category'=>'nullable|max:255', 'location'=>'nullable|max:255', 'year'=>'nullable|max:20',
            'description'=>'nullable', 'details'=>'nullable', 'client_details'=>'nullable',
            'images.*'=>'image|mimes:jpg,jpeg,png,webp|max:4096',
            'serial'=>'nullable|integer', 'status'=>'required|boolean',
        ]);
        $data['serial'] = $data['serial'] ?? 0;
        unset($data['image'], $data['images']);
        if ($file = $request->file('image')) {
            $name = uniqid().'.'.$file->extension();
            $file->move(public_path('uploads/clients'), $name);
            if ($project->image) @unlink(public_path($project->image));
            $data['image'] = 'uploads/clients/'.$name;
        }
        $project->fill($data)->save();
        $project->update(['slug' => \Illuminate\Support\Str::slug($project->title).'-'.$project->id]);
        foreach ($project->images()->whereIn('id', (array) $request->remove_images)->get() as $img) {
            @unlink(public_path($img->image));
            $img->delete();
        }
        foreach ($request->file('images', []) as $file) {
            $name = uniqid('g').'.'.$file->extension();
            $file->move(public_path('uploads/clients'), $name);
            $project->images()->create(['image' => 'uploads/clients/'.$name]);
        }
        return redirect()->route('admin.client.index')->with('success','Saved');
    }
    public function destroy($id) {
        $project = ClientProject::findOrFail($id);
        @unlink(public_path($project->image));
        foreach ($project->images as $img) @unlink(public_path($img->image));
        $project->delete();
        return back()->with('success','Deleted');
    }
}
