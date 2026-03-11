<?php
namespace App\Http\Controllers\Settings;
use App\Http\Controllers\Controller;
use App\Models\{HotelSetting, User};
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index() {
        $settings = HotelSetting::pluck('value','key')->toArray();
        return view('settings.index', compact('settings'));
    }
    public function update(Request $request) {
        $data = $request->except(['_token','_method']);
        foreach ($data as $key => $value) {
            HotelSetting::set($key, $value);
        }
        return redirect()->back()->with('success','Paramètres enregistrés avec succès.');
    }
}
