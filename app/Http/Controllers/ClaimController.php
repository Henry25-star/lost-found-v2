<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Claim;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function store(Request $request, Item $item)
    {
        abort_unless($item->status === 'approved' && $item->type === 'found', 404);
        if ($item->user_id === $request->user()->id) return back()->withErrors(['claim' => 'You cannot claim your own report.']);
        $data = $request->validate(['message' => 'required|string|min:10|max:2000']);
        Claim::create(['item_id' => $item->id, 'user_id' => $request->user()->id, 'message' => $data['message']]);
        return back()->with('success', 'Your claim was sent to the item owner and admin.');
    }
}
