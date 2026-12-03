<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Claim;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'lost' => Item::where('type', 'lost')->count(),
            'found' => Item::where('type', 'found')->count(),
            'reports' => Item::count(),
            'returned' => Item::where('status', 'returned')->count(),
            'users' => User::where('role', 'user')->count()
        ];
        $items = Item::with('user')->latest()->take(8)->get();
        $claims = Claim::with(['item', 'user'])->latest()->take(8)->get();
        return view('admin.dashboard', compact('stats', 'items', 'claims'));
    }
    public function updateItemStatus(Request $request, Item $item)
    {
        $data = $request->validate(['status' => 'required|in:pending,approved,returned,rejected']);
        $item->update($data);
        return back()->with('success', 'Item status updated.');
    }
    public function updateClaim(Request $request, Claim $claim)
    {
        $data = $request->validate(['status' => 'required|in:approved,rejected,pending']);
        $claim->update($data);
        if ($data['status'] === 'approved') $claim->item->update(['status' => 'returned']);
        return back()->with('success', 'Claim status updated.');
    }
}
