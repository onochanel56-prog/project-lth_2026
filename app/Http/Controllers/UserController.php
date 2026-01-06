<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Ad; 
use App\Services\ApiService; // ຢ່າລືມເອີ້ນໃຊ້ Service ທີ່ເຮົາສ້າງໃໝ່

class UserController extends Controller
{
    /**
     * ສະແດງໜ້າ Dashboard ຫຼັກຂອງ User
     */
    public function index() {
        // 1. ດຶງແຈ້ງການອັນລ້າສຸດທີ່ເປີດໃຊ້ງານ
        $noti = Notification::where('is_active', 1)->latest()->first();

        // 2. ດຶງລາຍການໂຄສະນາທັງໝົດທີ່ເປີດໃຊ້ງານ
        $ads = Ad::where('is_active', 1)->latest()->get();

        return view('user.dashboard', compact('noti', 'ads'));
    }

    /**
     * ສະແດງປະຫວັດແຈ້ງການທັງໝົດ
     */
    public function allNotifications() {
        $notifications = Notification::where('is_active', 1)->latest()->get();
        return view('user.notifications_all', compact('notifications'));
    }

    /**
     * ໜ້າຈັດການ Stock (ດຶງຂໍ້ມູນຈາກ API ຜ່ານ Service)
     */
    public function stock() {
        // 1. ເອີ້ນໃຊ້ ApiService ເພື່ອດຶງຂໍ້ມູນຈາກ LTH API
        $data = ApiService::getStockFromAPI();
        $items = $data["datas"] ?? [];

        // 2. ກັ່ນຕອງ LocationID ທີ່ບໍ່ຕ້ອງການ (Loc-Data Problem)
        $items = array_filter($items, function($item) {
            return ($item['LocationID'] ?? '') !== 'Loc-Data Problem';
        });

        // 3. ຈັດລຽງ Stock ຈາກຫຼາຍໄປໜ້ອຍ
        usort($items, function($a, $b) {
            return (int)($b['StockQty'] ?? 0) - (int)($a['StockQty'] ?? 0);
        });

        // 4. ກຽມ Dropdown ສຳລັບ Filter ໃນໜ້າ Blade
        $locations = array_unique(array_column($items, "LocationID"));
        $brands    = array_unique(array_column($items, "BrandID"));
        $itemtypes = array_unique(array_column($items, "ItemTypeID"));

        // 5. ສົ່ງຂໍ້ມູນທັງໝົດໄປຫາ view 'user.stock'
        return view('user.stock', [
            'items'     => $items,
            'jsonItems' => json_encode(array_values($items)), // ໃຊ້ໃນ JS Search
            'locations' => $locations,
            'brands'    => $brands,
            'itemtypes' => $itemtypes,
        ]);
    }

    /**
     * ໜ້າບັນທຶກການຂາຍ (Sell Out)
     */
    public function sellout() {
        return view('user.sellout'); 
    }
}