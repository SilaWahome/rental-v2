<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(Request $request)
    {
        $locationId = $request->get('location_id');
        $maxPrice = $request->get('max_price');
        $type = $request->get('type');
        $purpose = $request->get('purpose');

        // Build base queries
        $housesQuery = \App\Models\House::with('location')
            ->where('status', 'vacant')
            ->where('is_selling', false);
            
        $sellingQuery = \App\Models\House::with('location')
            ->where('is_selling', true);

        if ($locationId) {
            $housesQuery->where('location_id', $locationId);
            $sellingQuery->where('location_id', $locationId);
        }

        if ($maxPrice) {
            $housesQuery->where('rent', '<=', $maxPrice);
            $sellingQuery->where('sale_price', '<=', $maxPrice);
        }

        if ($type) {
            $housesQuery->where('type', $type);
            $sellingQuery->where('type', $type);
        }

        if ($purpose === 'rent') {
            $housesQuery->where('is_airbnb', false);
            $sellingProperties = collect();
        } elseif ($purpose === 'airbnb') {
            $housesQuery->where('is_airbnb', true);
            $sellingProperties = collect();
        } elseif ($purpose === 'sale') {
            $houses = collect();
        }

        if (!isset($houses)) {
            $houses = $housesQuery->latest()->get();
        }

        if (!isset($sellingProperties)) {
            $sellingProperties = $sellingQuery->latest()->get()->map(function($house) {
                $client = \App\Models\Client::first();
                $house->client_id = $client?->id;
                $house->client_name = $client?->name;
                
                $images = [];
                if ($house->image) $images[] = \Illuminate\Support\Facades\Storage::url($house->image);
                if ($house->gallery) {
                    foreach ($house->gallery as $img) {
                        $images[] = \Illuminate\Support\Facades\Storage::url($img);
                    }
                }
                if (empty($images)) {
                    $premiumImages = ['assets/luxury_1.png', 'assets/luxury_2.png', 'assets/luxury_3.png', 'assets/house_1.png'];
                    $images[] = asset($premiumImages[$house->id % 4]);
                }
                $house->resolved_images = array_values(array_unique($images));
                
                return $house;
            })->all();
        }

        $locations = \App\Models\Location::all();
        $types = \App\Models\House::distinct()->pluck('type')->filter();

        return view('frontend.home', compact('houses', 'sellingProperties', 'locations', 'types'));
    }

    public function blog()
    {
        $posts = \App\Models\Post::latest()->paginate(9);
        return view('frontend.blog', compact('posts'));
    }

    public function showPost(\App\Models\Post $post)
    {
        $post->load('comments');
        return view('frontend.post', compact('post'));
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string'
        ]);
        
        \App\Models\Contact::create($validated);
        return back()->with('success', 'Your message has been sent successfully.');
    }

    public function subscribeNewsletter(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:subscribers,email'
        ]);
        
        \App\Models\Subscriber::create($validated);
        return back()->with('success', 'You have been subscribed to our newsletter.');
    }

    public function locationFinancialReport(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::guard('web')->user();
        if (!$user || !($user->isAdmin() || $user->isSuperAdmin() || in_array($user->email, ['silaswahomeg@gmail.com']))) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'month' => 'nullable|string|max:15',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = $validated['month'] ?? now()->format('m');
        $year = $validated['year'] ?? now()->year;
        
        $expectedRevenues = \App\Models\Location::withSum('houses as total_rent', 'rent')
            ->pluck('total_rent', 'id');

        $actualRevenues = \App\Models\Payment::whereHas('invoice', function ($query) use ($month, $year) {
                $query->where('month', $month)->where('year', $year);
            })
            ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
            ->join('tenants', 'invoices.tenant_id', '=', 'tenants.id')
            ->join('houses', 'tenants.house_id', '=', 'houses.id')
            ->selectRaw('houses.location_id, sum(payments.amount) as total')
            ->groupBy('houses.location_id')
            ->pluck('total', 'location_id');

        $allExplanations = \App\Models\Invoice::where('month', $month)
            ->where('year', $year)
            ->whereNotNull('notes')
            ->join('tenants', 'invoices.tenant_id', '=', 'tenants.id')
            ->join('houses', 'tenants.house_id', '=', 'houses.id')
            ->select('houses.location_id', 'invoices.notes')
            ->get()
            ->groupBy('location_id')
            ->map(fn($invoices) => $invoices->pluck('notes')->filter()->unique()->join('; '));

        $locations = \App\Models\Location::all()->map(function ($location) use ($expectedRevenues, $actualRevenues, $allExplanations) {
            $expected = $expectedRevenues[$location->id] ?? 0;
            $actual = $actualRevenues[$location->id] ?? 0;
            
            $location->expected_revenue = $expected;
            $location->actual_revenue = $actual;
            $location->excess = $actual - $expected;
            $location->explanations = $allExplanations[$location->id] ?? '';
            
            return $location;
        });

        return view('frontend.location-report', compact('locations', 'month', 'year'));
    }
}
