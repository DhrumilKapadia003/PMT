<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\SettingsConfiguration;
use App\Models\Transaction;
use Brackets\AdminAuth\Models\AdminUser;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(){
        $settings = SettingsConfiguration::pluck('value', 'type')->toArray();
        return view('admin.settings.index', ['settings' => $settings]);
    }
    public function store(Request $request){
        $data = $request->except('wysiwygMedia');

        foreach ($data as $key => $value) {
            SettingsConfiguration::updateOrCreate(
                ['type' => $key], 
                ['value' => $value] 
            );
        }

        return response()->json([
            'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
        ], 200);
    }
    public function getCommission($rate = 500) {
        $adminId = 1; 
        $driverId=1;
        $adminCommission = SettingsConfiguration::where('type', 'admin_commission')->value('value');
        if ($adminCommission === null) {
            return response()->json(['error' => 'Admin commission not set in settings.'], 400);
        }
        $adminAmount = ($rate * $adminCommission) / 100;
        $driverAmount = $rate - $adminAmount;
        $adminEarnings = SettingsConfiguration::where('type', 'admin_earnings')->first();

        if (!$adminEarnings) {
            SettingsConfiguration::create([
                'type' => 'admin_earnings',
                'value' => round($adminAmount, 2)
            ]);
        } else {
            $adminEarnings->increment('value', round($adminAmount, 2));
        }

        Driver::where('id', $driverId)->increment('driver_wallet', round($driverAmount, 2));
        $transactions = [
            [
                'driver_id' => $driverId, 
                'transaction_date' => now(),
                'transaction_type' => 'cash',
                'transaction_token' => 0,
                'transaction_mode' => 'cash',
                'strip_response' => 0,
                'transaction_status' => 0,
                'transaction_amount' => round($driverAmount, 2),
                'transaction_notes' => "Driver received payment of $driverAmount after admin commission deduction.",
                'transaction_notes_ar' => "تم دفع مبلغ $driverAmount للسائق بعد خصم عمولة المسؤول."
            ],
            [
                'driver_id' => null, 
                'transaction_date' => now(),
                'transaction_type' => 'cash',
                'transaction_token' => 0,
                'transaction_mode' => 'cash',
                'strip_response' => 0,
                'transaction_status' => 0,
                'transaction_amount' => round($adminAmount, 2),
                'transaction_notes' => "Admin received commission of $adminAmount from transaction amount $rate.",
                'transaction_notes_ar' => "تم استلام عمولة المسؤول بقيمة $adminAmount من المبلغ الإجمالي $rate."
            ]
        ];

        Transaction::insert($transactions);

        return [
            'admin_amount' => round($adminAmount, 2),
            'driver_amount' => round($driverAmount, 2)
        ];
    }
    
}
