<?php
namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller {
    public function index(Request $r) {
        return Listing::live()
            ->when($r->district, fn ($q, $v) => $q->where('district', $v))
            ->when($r->type, fn ($q, $v) => $q->where('type', $v))
            ->latest()->paginate(20, ['id', 'district', 'type', 'area', 'rent']);
    }
    public function store(Request $r) {
        $data = $r->validate([
            'district' => 'required|string|max:40', 'type' => 'required|string|max:30',
            'area' => 'required|string|max:100', 'rent' => 'required|integer|min:1|max:10000000',
        ]);
        $l = new Listing($data);
        $l->user_id = $r->user()->id;
        $l->save();
        return response()->json(['id' => $l->id, 'status' => 'pending'], 201);
    }
}
