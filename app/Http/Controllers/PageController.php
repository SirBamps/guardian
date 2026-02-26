<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class PageController extends Controller
{
    /**
     * Show login page
     */
    public function login()
    {
        return view('login');
    }

    /**
     * Show admin dashboard with accurate statistics
     */
    public function admin()
    {
        $dashboardData = $this->getDashboardStatistics();
        // Get notifications
        $dashboardData['notifications'] = $this->getNotifications();
        $dashboardData['notificationCount'] = count($dashboardData['notifications']);
        return view('admin', $dashboardData);
    }

    /**
     * Calculate accurate dashboard statistics
     */
    private function getDashboardStatistics()
    {
        // 1. Critical Items (0-7 days to expiry)
        $criticalCount = Medicine::where('is_resolved', false)
            ->whereRaw('DATEDIFF(expiry_date, CURDATE()) <= 7')
            ->whereRaw('DATEDIFF(expiry_date, CURDATE()) >= 0')
            ->count();
        
        // 2. Warning Items (8-30 days to expiry)
        $warningCount = Medicine::where('is_resolved', false)
            ->whereRaw('DATEDIFF(expiry_date, CURDATE()) > 7')
            ->whereRaw('DATEDIFF(expiry_date, CURDATE()) <= 30')
            ->count();
        
        // 3. Safe Items (30+ days to expiry)
        $safeCount = Medicine::where('is_resolved', false)
            ->whereRaw('DATEDIFF(expiry_date, CURDATE()) > 30')
            ->count();
        
        // 4. Total unresolved medicines
        $totalMedicines = Medicine::where('is_resolved', false)->count();
        
        // 5. Total stock value
        $totalStockValue = Medicine::where('is_resolved', false)
            ->selectRaw('SUM(quantity * unit_price) as total')
            ->value('total') ?? 0;
        
        // 6. Total batches (medicines with different batch numbers)
        $totalBatches = Medicine::where('is_resolved', false)
            ->distinct('batch_number')
            ->count('batch_number');
        
        // 7. Monthly waste prevented
        $monthlyWastePrevented = Medicine::where('is_resolved', true)
            ->whereIn('resolve_reason', ['Expired', 'Damaged', 'Recalled', 'Contamination'])
            ->whereYear('resolved_date', date('Y'))
            ->whereMonth('resolved_date', date('m'))
            ->selectRaw('SUM(quantity * unit_price) as total')
            ->value('total') ?? 0;
        
        // 8. Total waste prevented (all time)
        $totalWastePrevented = Medicine::where('is_resolved', true)
            ->whereIn('resolve_reason', ['Expired', 'Damaged', 'Recalled', 'Contamination'])
            ->selectRaw('SUM(quantity * unit_price) as total')
            ->value('total') ?? 0;
        
        // 9. Calculate progress bar percentages
        $totalItems = $criticalCount + $warningCount + $safeCount;
        $criticalPercent = $totalItems > 0 ? round(($criticalCount / $totalItems) * 100) : 0;
        $warningPercent = $totalItems > 0 ? round(($warningCount / $totalItems) * 100) : 0;
        $safePercent = $totalItems > 0 ? round(($safeCount / $totalItems) * 100) : 0;
        
        // 10. Monthly savings (financial impact)
        $monthlySavings = $monthlyWastePrevented;
        
        // 11. Expired items count
        $expiredCount = Medicine::where('is_resolved', false)
            ->whereRaw('expiry_date < CURDATE()')
            ->count();
        
        // 12. Active alerts count (all critical + warning items)
        $activeAlerts = $criticalCount + $warningCount + $expiredCount;
        
        // 13. Total staff
        $totalStaff = User::where('role', 'staff')->count();
        
        return [
            'criticalCount' => $criticalCount,
            'warningCount' => $warningCount,
            'safeCount' => $safeCount,
            'totalMedicines' => $totalMedicines,
            'totalStockValue' => $totalStockValue,
            'totalBatches' => $totalBatches,
            'monthlyWastePrevented' => $monthlyWastePrevented,
            'totalWastePrevented' => $totalWastePrevented,
            'criticalPercent' => $criticalPercent,
            'warningPercent' => $warningPercent,
            'safePercent' => $safePercent,
            'monthlySavings' => $monthlySavings,
            'expiredCount' => $expiredCount,
            'activeAlerts' => $activeAlerts,
            'totalStaff' => $totalStaff,
            'currentUser' => auth()->user(),
            'generatedAt' => Carbon::now()->format('F d, Y \a\t H:i'),
        ];
    }


    /**
     * Show inventory management page
     */
    public function inventory()
    {
        return view('inventory');
    }

    /**
     * Show alerts center page
     */
    public function alerts(Request $request)
    {
        $medicineId = $request->query('medicine_id');
        $highlightMedicine = null;
        
        if ($medicineId) {
            $highlightMedicine = Medicine::find($medicineId);
        }
        
        return view('alerts', [
            'highlightMedicine' => $highlightMedicine,
            'highlightId' => $medicineId
        ]);
    }

    /**
     * Show staff management page (admin only)
     */
    public function staff()
    {
        return view('staff');
    }

    /**
     * Show reports page (admin only)
     */
    public function reports()
    {
        return view('reports');
    }

    /**
     * Get notifications for dashboard
     * Returns critical and warning medicines
     */
    private function getNotifications()
    {
        $notifications = [];

        // Critical medicines (0-7 days to expiry)
        $criticalMedicines = Medicine::where('is_resolved', false)
            ->whereRaw('DATEDIFF(expiry_date, CURDATE()) <= 7')
            ->whereRaw('DATEDIFF(expiry_date, CURDATE()) >= 0')
            ->orderBy('expiry_date', 'asc')
            ->limit(5)
            ->get();

        foreach ($criticalMedicines as $medicine) {
            $notifications[] = [
                'id' => $medicine->id,
                'type' => 'critical',
                'icon' => 'fa-exclamation-circle',
                'color' => 'danger',
                'badge' => 'CRITICAL',
                'title' => $medicine->name,
                'message' => "Expires on " . $medicine->expiry_date->format('M d, Y'),
                'timestamp' => "Soon",
                'batch' => $medicine->batch_number,
            ];
        }

        // Warning medicines (8-30 days to expiry)
        $warningMedicines = Medicine::where('is_resolved', false)
            ->whereRaw('DATEDIFF(expiry_date, CURDATE()) > 7')
            ->whereRaw('DATEDIFF(expiry_date, CURDATE()) <= 30')
            ->orderBy('expiry_date', 'asc')
            ->limit(5)
            ->get();

        foreach ($warningMedicines as $medicine) {
            $notifications[] = [
                'id' => $medicine->id,
                'type' => 'warning',
                'icon' => 'fa-clock',
                'color' => 'warning',
                'badge' => 'WARNING',
                'title' => $medicine->name,
                'message' => "Expires on " . $medicine->expiry_date->format('M d, Y'),
                'timestamp' => "Soon",
                'batch' => $medicine->batch_number,
            ];
        }

        // Expired medicines
        $expiredMedicines = Medicine::where('is_resolved', false)
            ->whereRaw('expiry_date < CURDATE()')
            ->orderBy('expiry_date', 'desc')
            ->limit(3)
            ->get();

        foreach ($expiredMedicines as $medicine) {
            $notifications[] = [
                'id' => $medicine->id,
                'type' => 'expired',
                'icon' => 'fa-ban',
                'color' => 'danger',
                'badge' => 'EXPIRED',
                'title' => $medicine->name,
                'message' => "Expired on " . $medicine->expiry_date->format('M d, Y'),
                'timestamp' => "Overdue",
                'batch' => $medicine->batch_number,
            ];
        }

        // Sort by type priority: expired > critical > warning
        usort($notifications, function($a, $b) {
            $priority = ['expired' => 0, 'critical' => 1, 'warning' => 2];
            return $priority[$a['type']] - $priority[$b['type']];
        });

        return array_slice($notifications, 0, 10); // Return top 10 notifications
    }


    /**
     * Show normal user dashboard
     */
    public function nuser()
    {
        $dashboardData = $this->getDashboardStatistics();
        // Get notifications
        $dashboardData['notifications'] = $this->getNotifications();
        $dashboardData['notificationCount'] = count($dashboardData['notifications']);
        return view('nuser', $dashboardData);
    }

    /**
     * Show normal user inventory
     */
    public function ninventory()
    {
        $medicines = Medicine::where('is_resolved', false)->orderBy('expiry_date')->get();
        $stats = [
            'total' => $medicines->count(),
            'low_stock' => $medicines->where('quantity', '<', 10)->count(),
            'expiring_soon' => $medicines->where('expiry_date', '<=', now()->addDays(30)->toDateString())->count(),
            'total_value' => $medicines->sum(function($m) { return $m->quantity * ($m->unit_price ?? 0); }),
        ];
        
        return view('ninventory', ['medicines' => $medicines, 'stats' => $stats]);
    }

    /**
     * Show normal user alerts
     */
    public function nalerts()
    {
        // Get all non-resolved medicines
        $medicines = Medicine::where('is_resolved', false)->get();
        
        // Categorize by expiry status
        $today = now()->toDateString();
        $sevenDaysFromNow = now()->addDays(7)->toDateString();
        $thirtyDaysFromNow = now()->addDays(30)->toDateString();
        
        // Critical: expiring in 7 days or less
        $critical = $medicines->filter(function($medicine) use ($sevenDaysFromNow, $today) {
            return $medicine->expiry_date <= $sevenDaysFromNow && $medicine->expiry_date >= $today;
        })->values();
        
        // Warning: expiring between 7 and 30 days
        $warning = $medicines->filter(function($medicine) use ($sevenDaysFromNow, $thirtyDaysFromNow) {
            return $medicine->expiry_date > $sevenDaysFromNow && $medicine->expiry_date <= $thirtyDaysFromNow;
        })->values();
        
        // Expired: already expired
        $expired = $medicines->filter(function($medicine) use ($today) {
            return $medicine->expiry_date < $today;
        })->values();
        
        // Get resolved medicines from current month
        $currentMonth = now()->startOfMonth();
        $resolvedThisMonth = Medicine::where('is_resolved', true)
            ->where('resolved_date', '>=', $currentMonth)
            ->count();
        
        // Calculate stats
        $stats = [
            'critical' => $critical->count(),
            'warning' => $warning->count(),
            'expired' => $expired->count(),
            'resolved' => $resolvedThisMonth
        ];
        
        return view('nalerts', [
            'critical' => $critical,
            'warning' => $warning,
            'expired' => $expired,
            'stats' => $stats
        ]);
    }

    /**
     * Show home/index page
     */
    public function index()
    {
        return view('index');
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = auth()->user();
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone' => 'nullable|string|max:20',
            ]);

            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'user' => $user
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change user password
     */
    public function changePassword(Request $request)
    {
        try {
            $user = auth()->user();

            $validated = $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|confirmed',
            ]);

            // Verify current password
            if (!Hash::check($validated['current_password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ], 422);
            }

            // Update password
            $user->update([
                'password' => Hash::make($validated['new_password'])
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully!'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error changing password: ' . $e->getMessage()
            ], 500);
        }
    }
}
