<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageUpload;
use App\Http\Controllers\Controller;
use App\Models\ServicePageSetting;
use Illuminate\Http\Request;

class ServicePageController extends Controller
{
    public function edit()
    {
        return view('backEnd.services.page', ['content' => ServicePageSetting::content()]);
    }

    public function update(Request $request)
    {
        $keys = array_diff(array_keys(ServicePageSetting::DEFAULTS), ['image']);
        $rules = array_fill_keys($keys, 'nullable|string|max:1000');
        $rules['video_url'] = 'nullable|url:http,https|max:255';
        $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
        $data = $request->validate($rules);

        $current = ServicePageSetting::content();
        unset($data['image']);
        $content = array_merge($current, array_map(fn ($v) => $v ?? '', $data));

        if ($request->hasFile('image')) {
            $old = $current['image'] === ServicePageSetting::DEFAULTS['image'] ? null : $current['image'];
            $content['image'] = ImageUpload::upload($request->file('image'), 'uploads/service/page', null, null, $old);
        }

        $setting = ServicePageSetting::firstOrNew();
        $setting->content = $content;
        $setting->save();

        return back()->with('success', 'Services page updated.');
    }
}
