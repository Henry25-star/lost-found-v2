<?php
namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function home()
    {
        $items = Item::with(['category', 'user'])
            ->where('status', 'approved')
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('items'));
    }

    public function index(Request $request)
    {
        $query = Item::with(['category', 'user'])
            ->where('status', 'approved');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('type') &&
            in_array($request->type, ['lost', 'found'])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $items = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('items.index', compact('items', 'categories'));
    }

    public function show(Item $item)
    {
        $isOwner = auth()->check() && auth()->id() == $item->user_id;
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';

        if ($item->status !== 'approved' && !$isOwner && !$isAdmin) {
            abort(404);
        }

        $item->load(['category', 'user']);

        return view('items.show', compact('item'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'type' => 'required|in:lost,found',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string|max:3000',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date',
            'contact_phone' => 'nullable|string|max:30',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pending';

        Item::create($data);

        return redirect()->route('items.mine')
            ->with('success', 'Your report was submitted and is waiting for admin approval.');
    }

    public function mine(Request $request)
    {
        $items = Item::with('category')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('items.mine', compact('items'));
    }
}
