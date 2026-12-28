<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageUpload;
use App\Http\Controllers\Controller;
use App\Models\HomePageSetting;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function edit()
    {
        return view('backEnd.settings.home', ['content' => HomePageSetting::content()]);
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (array_keys(HomePageSetting::defaults()) as $key) {
            $rules[$key] = HomePageSetting::isImage($key)
                ? 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
                : 'nullable|string|max:1000';
        }
        $rules['video_url'] = 'nullable|url:http,https|max:255';
        $data = $request->validate($rules);

        $content = HomePageSetting::content();
        foreach ($data as $key => $value) {
            if (!HomePageSetting::isImage($key)) {
                $content[$key] = $value ?? '';
            } elseif ($request->hasFile($key)) {
                $old = $content[$key] === HomePageSetting::defaults()[$key] ? null : $content[$key];
                $content[$key] = ImageUpload::upload($request->file($key), 'uploads/home', null, null, $old);
            }
        }

        $setting = HomePageSetting::firstOrNew();
        $setting->content = $content;
        $setting->save();

        return back()->with('success', 'Home page updated.');
    }
}
