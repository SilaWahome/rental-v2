<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\House;
use App\Models\IotechTransaction;
use App\Services\IotechService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function store(House $house, Request $request, IotechService $iotech)
    {
        $validated = $request->validate([
            'guest_name' => 'required|string|max:120',
            'guest_email' => 'required|email|max:150',
            'guest_phone' => 'required|string|max:30',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'notes' => 'nullable|string|max:500',
        ]);

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $nights = max(1, $checkIn->diffInDays($checkOut));

        $overlap = Booking::where('house_id', $house->id)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->whereBetween('check_in', [$checkIn, $checkOut])
                    ->orWhereBetween('check_out', [$checkIn, $checkOut])
                    ->orWhere(function ($q2) use ($checkIn, $checkOut) {
                        $q2->where('check_in', '<=', $checkIn)->where('check_out', '>=', $checkOut);
                    });
            })
            ->exists();

        if ($overlap) {
            return back()->with('error', 'Selected dates are already booked for this unit.');
        }

        $nightlyRate = (float) $house->rent;
        $totalAmount = round($nightlyRate * $nights, 2);
        $bookingType = ($house->is_hotel || $house->property_category === 'hotel') ? 'hotel' : 'airbnb';

        $booking = Booking::create([
            'client_id' => $house->client_id,
            'house_id' => $house->id,
            'booking_type' => $bookingType,
            'guest_name' => $validated['guest_name'],
            'guest_email' => $validated['guest_email'],
            'guest_phone' => $validated['guest_phone'],
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'nights' => $nights,
            'nightly_rate' => $nightlyRate,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'notes' => $validated['notes'] ?? null,
        ]);

        $feeRate = (float) config('services.iotech.platform_fee_rate', 0.10);
        $fee = round($totalAmount * $feeRate, 2);
        $ref = 'BKG-' . $booking->id . '-' . Str::upper(Str::random(8));

        $tx = IotechTransaction::create([
            'reference' => $ref,
            'client_id' => $house->client_id,
            'booking_id' => $booking->id,
            'payer_phone' => $validated['guest_phone'],
            'payer_name' => $validated['guest_name'],
            'category' => 'MobileMoney',
            'gross_amount' => $totalAmount,
            'platform_fee' => $fee,
            'net_amount' => round($totalAmount - $fee, 2),
            'currency' => 'UGX',
            'status' => 'pending',
            'initiated_by' => 'booking',
        ]);

        $res = $iotech->initializeCollection([
            'amount' => $totalAmount,
            'currency' => 'UGX',
            'reference' => $ref,
            'phone' => $validated['guest_phone'],
            'email' => $validated['guest_email'],
            'name' => $validated['guest_name'],
            'note' => ucfirst($bookingType) . " Booking #{$booking->id}",
        ]);

        if ($res['success']) {
            $tx->update(['iotech_transaction_id' => $res['transaction_id'] ?? null]);
            return back()->with('success', "Booking #{$booking->id} created ({$nights} nights, UGX " . number_format($totalAmount, 2) . "). Approve the Mobile Money prompt on {$validated['guest_phone']} (Ref: {$ref}).");
        }

        return back()->with('warning', "Booking #{$booking->id} saved, but payment prompt failed: " . ($res['message'] ?? 'Try again.'));
    }
}
