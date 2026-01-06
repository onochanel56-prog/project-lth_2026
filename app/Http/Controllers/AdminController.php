<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Notification;
use App\Models\Ad; 
use Illuminate\Support\Facades\File; // ໃຊ້ File ສໍາລັບຈັດການ Folder

class AdminController extends Controller
{
    public function index() {
        return view('admin.dashboard');
    }

    public function userIndex() {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function userStore(Request $request) {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:4',
            'full_name' => 'required'
        ]);

        User::create([
            'full_name' => $request->full_name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'code_staff' => $request->code_staff,
            'department' => $request->department,
        ]);

        return back()->with('success', 'ເພີ່ມຜູ້ໃຊ້ສຳເລັດ!');
    }

    public function notiIndex() {
        $notis = Notification::latest()->get();
        return view('admin.notifications.index', compact('notis'));
    }

    public function notiStore(Request $request) {
        Notification::create([
            'message' => $request->message,
            'is_active' => true
        ]);
        return back()->with('success', 'ເພີ່ມແຈ້ງການສຳເລັດ!');
    }

    public function adIndex() {
        $ads = Ad::latest()->get();
        return view('admin.ads.index', compact('ads'));
    }

    /**
     * ສ່ວນທີ່ແກ້ໄຂ: ໃຊ້ວິທີຍ້າຍໄຟລ໌ໄປໄວ້ public ໂດຍກົງ
     */
    public function adStore(Request $request) {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time().'.'.$image->getClientOriginalExtension();
            
            // ກຳນົດບ່ອນເກັບຮູບໃຫ້ໄປທີ່ public/uploads/ads (ບ່ອນນີ້ເຫັນແນ່ນອນ)
            $destinationPath = public_path('uploads/ads');
            
            // ຖ້າ Folder ບໍ່ມີ ໃຫ້ສ້າງໃໝ່
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true);
            }

            // ຍ້າຍຮູບໄປວາງໄວ້ໃນ Folder
            $image->move($destinationPath, $name); 

            // ບັນທຶກຊື່ໄຟລ໌ລົງ Database
            Ad::create([
                'image_path' => $name,
                'is_active' => true,
            ]);

            return back()->with('success', 'ເພີ່ມໂຄສະນາສຳເລັດ!');
        }

        return back()->with('error', 'ບໍ່ສາມາດອັບໂຫລດຮູບພາບໄດ້!');
    }

    public function adDelete($id) {
        $ad = Ad::findOrFail($id);
        
        // ບ່ອນເກັບໄຟລ໌
        $filePath = public_path('uploads/ads/' . $ad->image_path);
        
        // ລຶບໄຟລ໌ຕົວຈິງ
        if (File::exists($filePath)) {
            File::delete($filePath);
        }
        
        $ad->delete();
        return back()->with('success', 'ລຶບໂຄສະນາສຳເລັດ!');
    }
}