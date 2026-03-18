<?php

namespace App\Http\Controllers;

use App\Mail\AdminBookingApproved;
use App\Mail\AdminBookingNotification;
use App\Mail\BookingConfirmation;
use App\Mail\UserBookingConfirmation;
use App\Models\Booking;
use App\Models\BookingFeatures;
use App\Models\Car;
use App\Models\CmsInfo;
use App\Models\Discount;
use App\Models\Features;
use App\Models\Location;
use App\Models\Payment;
use App\Models\Setting;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Illuminate\Support\Str;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{

    public function showBookingForm(Request $request)
    {
        $locale = session('locale', 'en');
        $locations = Location::where('status', '1')->orderBy('title_en')->get()->map(function($location) use($locale){
            $location->title = $location["title_{$locale}"] ?? $location['title_en'];
            return $location;
        });
        $discounts = Discount::all();

        $selectedCarId = session('booking.selected_car_id'); 
        $car = null;
        $features = collect(); 
        $totalRentalDays = session('booking.total_rental_days');  
        
        if ($selectedCarId) {
            $car = Car::find($selectedCarId); 
            if ($car) {
                 $car->title_localized = $locale === 'el' ? $car->title_el : $car->title;
            }
        }

        $minimumRentalPeriod = DB::table('cms_settings')
        ->where('key', 'minimum_rental_period')
        ->value('value');

        $showCarsWithoutPrices = DB::table('cms_settings')
        ->where('key', 'show_cars_no_prices')
        ->value('value');

        $carsWithPrices = Car::with(['category.stopSales'])->where('situation', 'Active')
            ->when(!$showCarsWithoutPrices, function ($query) {
                $query->whereHas('car_seasons', function ($subQuery) {
                    $subQuery->whereNotNull('price');
                });
            })
            ->get()->map(function ($car) use ($locale) {
                $car->title_lan = $locale === 'el' ? $car->title_el : $car->title;
                return $car;
            });

        $carsWithPrices = $carsWithPrices->sortBy(function ($car) {
            return $car->category->name ?? '';
        })->values();

        // Initialize stop_sales_for_period as false - it will be updated via AJAX
        // foreach ($carsWithPrices as $car) {
        //     $car->category->stop_sales_for_period = false;
        // }

        $features = Features::where('situation', 'active')->orderBy('display_order', 'asc')->get()->map(function ($feature) use ($locale) {
                $feature->title = $feature["title_{$locale}"] ?? $feature->title_en;
                return $feature;
        });

        return view('booking.booking', compact('carsWithPrices', 'locations', 'car', 'features','totalRentalDays','discounts', 'minimumRentalPeriod'));
    }
    
    public function validateDiscountCode(Request $request)
    {
        $code = $request->input('code');

        $exists = Discount::where('code', $code)->exists();

        return response()->json(['valid' => $exists]);
    }
    

  public function updateDates(Request $request)
    {
        $pickupDate = $request->input('pickup_date');
        $returnDate = $request->input('return_date');
        $discountCode = $request->input('discount_code');
    
        if (!$pickupDate || !$returnDate) {
            return response()->json(['success' => false, 'message' => 'Invalid dates provided.']);
        }
    
        $pickup = Carbon::parse($pickupDate);
        $return = Carbon::parse($returnDate);
        $totalDays = $pickup->diffInDays($return);
        $totalDays = $totalDays > 0 ? $totalDays : 1;
        
        // Update session with new dates
        session([
            'booking.date_start' => $pickup,
            'booking.date_stop' => $return,
            'booking.total_rental_days' => $totalDays,
        ]);
    
        $discount = null;
        $discountPercentage = 0;
        if ($discountCode) {
            $discount = Discount::where('code', $discountCode)->first();
            if ($discount) {
                $discountPercentage = $discount->discount;
            }
        }
        
        $showCarsWithoutPrices = DB::table('cms_settings')
            ->where('key', 'show_cars_no_prices')
            ->value('value');
    
       // Get cars with category and stopSales relationship
        $cars = Car::with(['category.stopSales'])->where('situation', 'Active')
            ->when(!$showCarsWithoutPrices, function ($query) {
                $query->whereHas('car_seasons', function ($subQuery) {
                    $subQuery->whereNotNull('price');
                });
            })
            ->get();
            
            
        $carSeasons = DB::table('cars_seasons')
            ->join('season_ranges', 'cars_seasons.season_id', '=', 'season_ranges.season_id')
            ->select(
                'cars_seasons.*',
                'season_ranges.id as season_range_id',
                'season_ranges.start_day',
                'season_ranges.start_month',
                'season_ranges.stop_day',
                'season_ranges.stop_month'
            )
            ->get();
    
            $daysBetween = collect();
            for ($date = $pickup->copy(); $date->lt($return); $date->addDay()) {
                $daysBetween->push($date->copy());
            }
            
    
        $carsWithPrices = $cars->map(function ($car) use ($carSeasons, $totalDays, $daysBetween, $pickup, $return) {
            $availableSeasons = $carSeasons->where('car_id', $car->id);
            $seasonDays = [];
    
            foreach ($daysBetween as $date) {
                foreach ($availableSeasons as $season) {
                    $year = $date->year;
                    $start = Carbon::create($year, $season->start_month, $season->start_day);
                    $end = Carbon::create($year, $season->stop_month, $season->stop_day);
    
                    if ($end->lt($start)) {
                        $end->addYear();
                    }
    
                    if ($date->between($start, $end)) {
                        $key = $season->season_id . '-' . $season->season_range_id;
    
                        if (!isset($seasonDays[$key])) {
                            $seasonDays[$key] = [
                                'season_id' => $season->season_id,
                                'season_range_id' => $season->season_range_id,
                                'days' => 0,
                                'season' => $season
                            ];
                        }
    
                        $seasonDays[$key]['days']++;
                        break;
                    }
                }
            }
    
            $totalPrice = 0;
            $carSeasonPrices = [];
            $tooltip = '';
            $tooltip_text = '';
            $index = 0;
    
            foreach ($seasonDays as $key => $info) {
                $days = $info['days'];
                $season = $info['season'];
    
                if ($days <= 0) continue;
    
                $seasonMatches = $availableSeasons->where('season_id', $season->season_id);
                $carSeason = $seasonMatches->firstWhere('days', $totalDays);
    
                if (!$carSeason) {
                    $carSeason = $seasonMatches->filter(fn($s) => $s->days <= $totalDays)->sortByDesc('days')->first();
                }
    
                if ($carSeason) {
                    $contribution = $carSeason->price * $days;
                    $totalPrice += $contribution;
    
                    if ($index == 0) {
                        $season_start_date = $pickup->format('d/m/Y');
                        $season_end_date = Carbon::create($pickup->year, $season->stop_month, $season->stop_day);
                        if ($season_end_date->lt($pickup)) {
                            $season_end_date->addYear();
                        }
                        $season_end_date = $season_end_date->gt($return)
                            ? $return->format('d/m/Y')
                            : $season_end_date->format('d/m/Y');
                    } else {
                        $season_start = Carbon::create($pickup->year, $season->start_month, $season->start_day);
                        if ($season_start->lt($pickup)) {
                            $season_start->addYear();
                        }
                        $season_start_date = $season_start->format('d/m/Y');
                        $season_end_date = $season_start->copy()->addDays($days)->format('d/m/Y');

                    }
    
                    $tooltip_text .= $season_start_date . ' - ' . $season_end_date . ' : ' .
                        $days . ' x €' . number_format($carSeason->price, 2) .
                        ' = €' . number_format($carSeason->price * $days, 0) . "\n";
    
                    $tooltip .= $season_start_date . '<br>' . $season_end_date . '<br>' .
                        $days . ' Days x<br>€' . number_format($carSeason->price, 2) . "\n<br> - <br>";
    
                    $carSeasonPrices[] = [
                        'season_start_date' => $season_start_date,
                        'season_end_date' => $season_end_date,
                        'season_id' => $season->season_id,
                        'days' => $days,
                        'price_per_day' => $carSeason->price,
                        'contribution' => $contribution,
                        'start_date' => $pickup->format('d/m/Y'),
                        'end_date' => $return->format('d/m/Y'),
                        'seasonId' => $carSeason->season_id,
                        'totalDays' => $totalDays,
                        'totalPrice' => $carSeason->price * $totalDays,
                        'seasonPrice' => $carSeason->price,
                        'carSeason' => $carSeason,
                    ];
    
                    $index++;
                }
            }
    
            $creditCardDiscount = $car->category->credit_card_discount ?? 0;
            $cashDiscount = $car->category->cash_discount ?? 0;
            
            // Check stop sales for current period
            $car->category->stop_sales_for_period = $car->category->stopSales->contains(function ($stopSale) use ($pickup, $return) {
                return !(
                    $return->lt(Carbon::parse($stopSale->stop_sales_from)) ||
                    $pickup->gt(Carbon::parse($stopSale->stop_sales_to))
                );
            });
    
            $car->tooltip = $tooltip;
            $car->tooltip_text = $tooltip_text;
            $car->totalPrice = $totalPrice;
            $car->pay_online_price = $totalPrice - $totalPrice * ($creditCardDiscount / 100);
            $car->pay_on_arrival_price = $totalPrice - $totalPrice * ($cashDiscount / 100);
            $car->carSeasonPrices = $carSeasonPrices;
    
            return $car;
        });
    
        session([
            'booking.carsWithPrices' => $carsWithPrices,
            'booking.discountPercentage' => $discountPercentage,
            'booking.discountCode' => $discountCode,
        ]);
    
        return response()->json([
            'success' => true,
            'carsWithPrices' => $carsWithPrices,
            'pickupDate' => $pickupDate,
            'returnDate' => $returnDate,
            'totalDays' => $totalDays,
            'discountApplied' => $discount ? true : false,
            'discountPercentage' => $discountPercentage,
        ]);
    }

    
    
    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'pickup_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:pickup_date',
            'pickup_time' => 'required|date_format:H:i',
            'return_time' => 'required|date_format:H:i',
            'pickup_location' => 'required|string',
            'return_location' => 'required|string',
            'dataBookingdiscount_code' => 'nullable|string',
            'pickup_flight_number' => 'nullable|string',
            'return_flight_number' => 'nullable|string',
            'same_location' => 'nullable|boolean',
        ]);

        // Combine pickup date and time
        $pickupDateTime = Carbon::parse("{$validated['pickup_date']} {$validated['pickup_time']}");
        $returnDateTime = Carbon::parse("{$validated['return_date']} {$validated['return_time']}");

        // Calculate the total rental days
        $totalRentalDays = $pickupDateTime->diffInDays($returnDateTime);

        $pickupLocation = Location::find($validated['pickup_location']);
        $returnLocation = Location::find($validated['return_location']);

        // Save in session or to DB
        session([
            'booking.date_start' => $pickupDateTime,
            'booking.date_stop' => $returnDateTime, 
            'booking.pickup_location' => $pickupLocation->id,
            'booking.return_location' => $returnLocation->id,
            'booking.pickup_location_price' => $pickupLocation->price, 
            'booking.return_location_price' => $returnLocation->price,
            'booking.pickup_flight_number' => $validated['pickup_flight_number'] ?? null,
            'booking.return_flight_number' => $validated['return_flight_number'] ?? null,
            'booking.same_location' => $validated['same_location'] ?? false,
            'booking.discount_code' => $validated['dataBookingdiscount_code'] ?? null,
            'booking.total_rental_days' => $totalRentalDays, 
        ]);

        return response()->json(['success' => true]);
    }

    public function storeStep2(Request $request)
    {
        $validated = $request->validate([
            'selected_car_id' => 'required|numeric',
            'selected_car_name' => 'required|string',
            'brochure_rate' => 'required|numeric',
            'pay_online' => 'required|numeric',
            'pay_on_arrival' => 'required|numeric',
            'cc_discount' => 'required|numeric',
            'cash_discount' => 'required|numeric',
            'car_tooltip' => 'nullable|string',
        ]);
    
        // Store data in session only
        session([
            'booking.selected_car_id' => $validated['selected_car_id'],
            'booking.selected_car_name' => $validated['selected_car_name'],
            'booking.brochure_rate' => $validated['brochure_rate'],
            'booking.pay_online' => $validated['pay_online'],
            'booking.pay_on_arrival' => $validated['pay_on_arrival'],
            'booking.cc_discount' => $validated['cc_discount'],
            'booking.cash_discount' => $validated['cash_discount'],
            'booking.car_tooltip_' . $validated['selected_car_id'] => $validated['car_tooltip'], // Store tooltip by car_id
            'booking.carObject' => $request->carObject
        ]);
    
        return response()->json([
            'success' => true,
            'car_tooltip' => $carObject['tooltip_text'] ?? '',
        ]);
    }

    public function getSessionData()
    {
        $step3 = session('booking.step3', []);
        $extras = session('booking.extras', []);
        
        $extrasCost = collect($extras)->sum('total');
    
        return response()->json([
            'brochure_rate' => session('booking.brochure_rate'),
            'cash_discount' => session('booking.cash_discount'),
            'pay_online' => session('booking.pay_online'),
            'discount_code' => session('booking.discount_code'),
            'extras_total' => $extrasCost,
            'pickup_location_price' => session('booking.pickup_location_price'),
            'return_location_price' => session('booking.return_location_price'),
        ]);
    }
    
    public function storeStep3(Request $request)
    {
        $data = $request->only([
            'name',
            'last_name',
            'address',
            'zip',
            'city',
            'state_country',
            'phone_number',
            'mobile',
            'email',
            'fax',
            'flight_number',
            'accommodation_start',
            'return_flight_number_info',
            'accommodation_stop',  
            'remarks',
            'terms'
        ]);

        $extrasData = json_decode($request->input('extras_data', '[]'), true);

        // Retrieve existing booking session data
        $booking = session()->get('booking', []);

        // Update step3 and extras
        $booking['step3'] = $data;
        $booking['extras'] = $extrasData;

        if (empty($booking['pickup_flight_number']) && !empty($data['flight_number'])) {
            $booking['pickup_flight_number'] = $data['flight_number'];
        }
    
        if (empty($booking['return_flight_number']) && !empty($data['return_flight_number_info'])) {
            $booking['return_flight_number'] = $data['return_flight_number_info'];
        }

        // Save back into session
        session()->put('booking', $booking);

        return response()->json(['success' => true]);
    }


    public function storeCostAnalysis(Request $request)
    {
        $validated = $request->validate([
            'brochure_rate' => 'required|numeric',
            'discount_amount' => 'required|numeric',
            'subtotal' => 'required|numeric',
            'extras_cost' => 'required|numeric',
            'location_cost' => 'required|numeric',
            'total_before_discount' => 'required|numeric',
            'member_discount' => 'required|numeric',
            'final_total' => 'required|numeric',
            'deposit_cost' => 'required|numeric',
            'balance_pay' => 'required|numeric',
            'payment_method' => 'required|string',
            'pay_online_discount' => 'nullable|numeric', // Added this line for validation
        ]);

        // Retrieve pickup and return location prices from session
        $pickupLocationPrice = session('booking.pickup_location_price', 0);
        $returnLocationPrice = session('booking.return_location_price', 0);

        // If locations are the same, set both prices to pickup location price
        if (session('booking.same_location', false)) {
            $locationStartPrice = $pickupLocationPrice;
            $locationStopPrice = $pickupLocationPrice; // Same price for both if same location
        } else {
            $locationStartPrice = $pickupLocationPrice;
            $locationStopPrice = $returnLocationPrice;
        }

        $payOnlineDiscount = $validated['pay_online_discount'] ?? 0;    

        session([
            'booking.brochure_rate' => $validated['brochure_rate'],
            'booking.discount_amount' => $validated['discount_amount'],
            'booking.subtotal' => $validated['subtotal'],
            'booking.extras_cost' => $validated['extras_cost'],
            'booking.location_cost' => $validated['location_cost'],
            'booking.total_before_discount' => $validated['total_before_discount'],
            'booking.member_discount' => $validated['member_discount'],
            'booking.final_total' => $validated['final_total'],
            'booking.deposit_cost' => $validated['deposit_cost'],
            'booking.balance_pay' => $validated['balance_pay'],
            'booking.payment_method' => $validated['payment_method'],
            'booking.pay_online_discount' => $payOnlineDiscount, 
            'booking.location_start_price' => $locationStartPrice, 
            'booking.location_stop_price' => $locationStopPrice, 
        ]);
    
        Log::info('Cost analysis stored in session:', session()->all());
        return response()->json(['success' => true]);
    }

    
    public function finalizeBooking(Request $request)
    {
        try {
            // Get session data
            $bookingData = session('booking');
            $selectedCarId = session('booking.selected_car_id');
            $carObject = session('booking.carObject');
            $carTooltip = $carObject['tooltip_text'] ?? '';
            // $token = (string) random_int(100000000, 999999999);
            $token = '';
            for ($i = 0; $i < 12; $i++) {
                $token .= random_int(0, 9);
            }
    
            $isStripe = isset($bookingData['payment_method']) && $bookingData['payment_method'] === 'stripe';
            $paymentIntentId = $request->input('paymentIntentId');
    
            if ($isStripe) {
                if (!$paymentIntentId) {
                    return redirect()->back()->with('error', 'Stripe paymentIntentId missing.');
                }
    
                Stripe::setApiKey(config('services.stripe.secret'));
                $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
    
                if ($paymentIntent->status !== 'succeeded') {
                    return redirect()->back()->with('error', 'Stripe payment not successful.');
                }
            }
    
            // ✅ Create Booking
            $booking = Booking::create([
                'date_start' => $bookingData['date_start'],
                'date_stop' => $bookingData['date_stop'],
                'location_pickup' => $bookingData['pickup_location'],
                'location_return' => $bookingData['return_location'],
                'flight_number' => $bookingData['pickup_flight_number'],
                'flight_number_return' => $bookingData['return_flight_number'],
                'car_id' => $bookingData['selected_car_id'],
                'first_name' => $bookingData['step3']['name'],
                'last_name' => $bookingData['step3']['last_name'],
                'email' => $bookingData['step3']['email'],
                'phone1' => $bookingData['step3']['phone_number'],
                'phone2' => $bookingData['step3']['mobile'],
                'fax' => $bookingData['step3']['fax'],
                'address_street' => $bookingData['step3']['address'],
                'address_city' => $bookingData['step3']['city'],
                'address_code' => $bookingData['step3']['zip'],
                'address_country' => $bookingData['step3']['state_country'],
                'notes' => $bookingData['step3']['remarks'] ?? '-',
                'car_price' => $bookingData['brochure_rate'],
                'car_price_cc' => $bookingData['pay_online'],
                'car_price_cash' => $bookingData['pay_on_arrival'],
                'car_discount_cc' => $bookingData['cc_discount'],
                'car_discount_cash' => $bookingData['cash_discount'],
                'extras_price' => $bookingData['extras_cost'] ?? 0,
                'date_start_price' => $bookingData['total_before_discount'] ?? 0,
                'date_stop_price' => $bookingData['final_total'] ?? 0,
                'location_start_price' => $bookingData['location_start_price'] ?? 0,
                'location_stop_price' => $bookingData['location_stop_price'] ?? 0,
                'accommodation_start' => $bookingData['step3']['accommodation_start'] ?? null,
                'accommodation_stop' => $bookingData['step3']['accommodation_stop'] ?? null,
                'range_prices' => $carTooltip,
                'days' => $bookingData['total_rental_days'],
                'amount' => $bookingData['pay_on_arrival'],
                'advance' => $bookingData['deposit_cost'] ?? 0,
                'token' => $token,
                'language' => 'en',
                'created_ip' => request()->ip(),
                'status' => 3,
                'terms' => true,
                'payment_method' => $isStripe ? 'stripe' : 'cash',
                'discount_code' => $bookingData['discount_code'] ?? 0,
                'discount_percent' => $bookingData['member_discount'] ?? 0,
                'amount_final' => $bookingData['balance_pay'] ?? 0,
            ]);
    
            // ✅ Save Extras
            foreach ($bookingData['extras'] ?? [] as $extra) {
                BookingFeatures::create([
                    'booking_id' => $booking->id,
                    'feature_id' => $extra['id'],
                    'price' => $extra['price'],
                    'charge_daily' => $extra['charge_daily'] ?? false,
                ]);
            }
    
            // ✅ Save Payment
            Payment::create([
                'type' => $isStripe ? 'Credit Card' : 'Cash',
                'reference' => Str::uuid(),
                'booking_id' => $booking->id,
                'first_name' => $booking->first_name,
                'method' => $isStripe ? 'Stripe' : 'Pay On Delivery',
                'transaction' => $isStripe ? $paymentIntentId : null,
                'session_id' => session()->getId(),
                'amount' => $isStripe ? $booking->advance : $booking->amount_final,
                'currency_code' => '978',
                'currency_symbol' => '€',
                'created_ip' => request()->ip(),
                'validated' => now(),
                'confirmed' => now(),
                'result' => $isStripe ? 'Stripe Success' : '-',
                'status' => 'Completed',
                'proxypay_id' => 0,
                'message' => null,
                'paymentTotal' => $isStripe ? $booking->advance : $booking->amount_final,
                'payMethod' => $isStripe ? 'stripe' : 'cash',
                'txld' => null,
                'paymentRef' => $booking->token,
            ]);
    
            // ✅ Send Email Notification
            try {
                $emailTo = Setting::where('key', 'email_to')->value('value');
                $pickupLocation = Location::find($booking->location_pickup);
                $returnLocation = Location::find($booking->location_return);
                Mail::to($emailTo)->send(new AdminBookingNotification($booking, $pickupLocation, $returnLocation));
                
                $userEmail = $bookingData['step3']['email'];
                Mail::to($userEmail)->send(new BookingConfirmation($booking, $pickupLocation, $returnLocation));
            } catch (\Exception $e) {
                Log::error('Booking email notifications failed: ' . $e->getMessage());
            }
    
            Log::info('Booking created', ['booking_id' => $booking->id]);
    
            session(['thankyou_booking_id' => $booking->id]);
            session()->forget('booking');

            if ($isStripe) {
                session()->forget('booking');
                return response()->json(['success' => true]);
            }
    
            return redirect()->route('booking.thankyou')->with('booking_id', $booking->id);
        } catch (\Exception $e) {
            Log::error('Error finalizing booking: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while finalizing the booking.');
        }
    }

    public function createPaymentIntent(Request $request)
        {
        try {
            // Get booking data from session
            $bookingData = session('booking');

            // Validate session data
            if (!$bookingData || !isset($bookingData['deposit_cost'])) {
                return response()->json(['error' => 'Booking data not found or amount is missing.'], 400);
            }

            // Convert amount to cents (Stripe requires smallest currency unit)
            $amount = $bookingData['deposit_cost'] * 100;

            // Set Stripe secret key
            Stripe::setApiKey(config('services.stripe.secret'));

            // Create PaymentIntent
            $customer = \Stripe\Customer::create([
                'name' => $bookingData['step3']['name'] . ' ' . $bookingData['step3']['last_name'],
                'email' => $bookingData['step3']['email'],
                'phone' => $bookingData['step3']['phone_number'],
            ]);
            
            $intent = PaymentIntent::create([
                'amount' => (int) $amount,
                'currency' => 'eur',
                'description' => 'Greekstone Payment',
                'customer' => $customer->id,
            ]);

            // Return client secret to frontend
            return response()->json([
                'clientSecret' => $intent->client_secret,
            ]);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error creating PaymentIntent: ' . $e->getMessage());

            return response()->json(['error' => 'Failed to create PaymentIntent. Please try again later.'], 500);
        }
    }

    public function thankYou()
    {
        $bookingId = session('thankyou_booking_id');

        if (!$bookingId) {
             return redirect()->route('searchBookingForm'); 
        }

        $booking = Booking::with(['car', 'features.feature'])->findOrFail($bookingId);
        $car = $booking->car;
        $features = $booking->features;
        $pickupLocation = Location::find($booking->location_pickup);
        $returnLocation = Location::find($booking->location_return);
        $payment = Payment::where('booking_id', $booking->id)->first();
        $pickupDate = Carbon::parse($booking->date_start);
        $returnDate = Carbon::parse($booking->date_stop);
        $totalRentalDays = $pickupDate->diffInDays($returnDate);

        // Clear the session so booking isn't viewable again by anyone
        session()->forget('thankyou_booking_id');

        return view('booking.thankyou', compact(
            'booking',
            'features',
            'pickupLocation',
            'returnLocation',
            'car',
            'payment',
            'pickupDate',
            'returnDate',
            'totalRentalDays'
        ));
    }

    public function searchBookingForm()
    {
        return view('booking.search');
    }

    public function searchBooking(Request $request)
    {
        // Validate the input token
        $request->validate([
            'token' => 'required|string',
        ]);
    
        // Get the booking with relations by token
        $booking = Booking::with(['car', 'features.feature'])->where('token', $request->token)->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found.');
        }
    
        // Fetch additional data
        $pickupLocation = Location::find($booking->location_pickup);
        $returnLocation = Location::find($booking->location_return);
        $payment = Payment::where('booking_id', $booking->id)->first();
        $pickupDate = Carbon::parse($booking->date_start);
        $returnDate = Carbon::parse($booking->date_stop);
        $totalRentalDays = $pickupDate->diffInDays($returnDate);
        
        $locale = session('locale', 'en');

        $cmsSections = CmsInfo::where('key', 'success')->first();
            if ($cmsSections) {
            $cmsSections->title = $cmsSections["title_{$locale}"] ?? '';
            $cmsSections->subtitle = $cmsSections["subtitle_{$locale}"] ?? '';
            $cmsSections->text = html_entity_decode($cmsSections["text_{$locale}"]);
        };
    
        // Return view with all required data
        return view('booking.details', [
            'booking' => $booking,
            'pickupLocation' => $pickupLocation,
            'returnLocation' => $returnLocation,
            'payment' => $payment,
            'totalRentalDays' => $totalRentalDays,
            'cmsSections' => $cmsSections,
        ]);
    }

    public function sendBookingConfirmation(Request $request)
    {
        $booking = Booking::where('token', $request->booking_token)->firstOrFail();
    
        $pickupLocation = Location::find($booking->location_pickup);
        $returnLocation = Location::find($booking->location_return);
    
        Mail::to($booking->email)->send(new BookingConfirmation($booking, $pickupLocation, $returnLocation));
    
        return response()->json(['message' => 'Booking confirmation email sent successfully.']);
    }


    public function bookingindex(Request $request)
    {
        $cars = Car::where('situation', 'Active')->get();
        $perPage = Setting::where('key', 'management_items_per_page')->value('value') ?? 15;
    
        $bookingsQuery = Booking::with('car')->latest();
    
        // Apply filters if any
        if ($request->filled('booking_id')) {
            $bookingsQuery->where('id', $request->booking_id);
        }
    
        if ($request->filled('created')) {
            $bookingsQuery->whereDate('created_at', $request->created);
        }
    
        if ($request->filled('first_last_name')) {
            $bookingsQuery->where(function($query) use ($request) {
                $query->where('first_name', 'like', '%' . $request->first_last_name . '%')
                      ->orWhere('last_name', 'like', '%' . $request->first_last_name . '%');
            });
        }
    
        if ($request->filled('car')) {
            $bookingsQuery->whereHas('car', function($query) use ($request) {
                $query->where('title', 'like', '%' . $request->car . '%');
            });
        }
    
        if ($request->filled('receipt')) {
            $bookingsQuery->where('pickup_location', 'like', '%' . $request->receipt . '%');
        }
    
        if ($request->filled('return')) {
            $bookingsQuery->where('return_location', 'like', '%' . $request->return . '%');
        }
    
        if ($request->filled('code')) {
            $bookingsQuery->where('token', 'like', '%' . $request->code . '%');
        }
    
        if ($request->filled('amount')) {
            $bookingsQuery->where('amount_final', $request->amount);
        }
    
        if ($request->filled('exc_code')) {
            $bookingsQuery->where('discount_code', 'like', '%' . $request->exc_code . '%');
        }
    
        if ($request->filled('status')) {
            if ($request->status == 'Inactive') {
                $bookingsQuery->where('status', 0);
            } elseif ($request->status == 'active') {
                $bookingsQuery->where('status', 1);
            } elseif ($request->status == 'completed') {
                $bookingsQuery->where('status', 5);
            } elseif ($request->status == 'approval') {
                $bookingsQuery->where('status', 3);
            }
        }
    
        $bookings = $bookingsQuery->paginate($perPage)->withQueryString(); // Correct order
    
        return view('reservation.index', compact('bookings', 'cars'));
    }

    public function bookingedit($id)
    {
        $booking = Booking::with(['features.feature', 'payment'])->findOrFail($id); // feature relation loads the extra name/title
        $cars = Car::all();
        $allExtras = Features::where('situation', 'active')->get();

        $locations = Location::where('status', '1')->get();

        return view('reservation.edit', compact('booking', 'cars', 'allExtras','locations'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        // Update main booking fields
        $booking->update([
            'date_start'           => $request->date_start,
            'date_stop'            => $request->date_stop,
            'location_pickup'      => $request->pickup_location,
            'location_return'      => $request->return_location,
            'accommodation_start'  => $request->pickup_accommodation,
            'accommodation_stop'   => $request->return_accommodation,
            'flight_number'        => $request->pickup_flight_number,
            'flight_number_return' => $request->return_flight_number,
            'discount_code'        => $request->discount_code,
            'amount'               => $request->amount_final,
            'advance'              => $request->amount_advance,
            'amount_final'         => $request->amount_balance,
            'status'               => $request->status,
            'car_id'               => $request->car_id,
            'first_name'           => $request->first_name,
            'last_name'            => $request->last_name,
            'address_street'       => $request->address,
            'address_city'         => $request->city,
            'address_code'         => $request->postal_code,
            'address_country'      => $request->country,
            'phone1'               => $request->phone1,
            'phone2'               => $request->phone2,
            'fax'                  => $request->fax,
            'email'                => $request->email,
            'notes'                => $request->notes,
            'language'             => $request->language,
            'terms'       => $request->has('terms_accepted'),
        ]);

        // Update extras (if any)
        $booking->features()->delete(); // Clear old extras first

        if ($request->has('extras')) {
            foreach ($request->extras as $extra) {
                if (!empty($extra['id'])) {
                    $booking->features()->create([
                        'feature_id'    => $extra['id'],
                        'price'         => $extra['price'] ?? 0,
                        'charge_daily'  => isset($extra['charge_per_day']) ? 1 : 0,
                    ]);
                }
            }
        }

        return redirect()->route('bookingindex')->with('success', 'Booking updated successfully.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('bookingindex')->with('success', 'Booking deleted successfully.');
    }

    public function deleteMultiple(Request $request)
    {
        $bookings = $request->input('booking_ids');

        if ($bookings) {
            Booking::whereIn('id', $bookings)->delete();
            return redirect()->back()->with('success', 'Selected Booking deleted successfully.');
        }

        return redirect()->back()->with('error', 'No Booking selected for deletion.');
    }

    public function awaitingapproval(Request $request)
    {
        // Initial query for bookings with status 3
        $bookingsQuery = Booking::where('status', '3')->latest();
       
        if ($request->filled('created')) {
            $bookingsQuery->whereDate('created_at', $request->created);
        }

        if ($request->filled('first_last_name')) {
            $bookingsQuery->where(function($query) use ($request) {
                $query->where('first_name', 'like', '%' . $request->first_last_name . '%')
                      ->orWhere('last_name', 'like', '%' . $request->first_last_name . '%');
            });
        }
       
        if ($request->filled('receipt')) {
            $bookingsQuery->where('date_start', 'like', '%' . $request->receipt . '%');
        }
       
        if ($request->filled('return')) {
            $bookingsQuery->where('date_stop', 'like', '%' . $request->return . '%');
        }
       
        if ($request->filled('car')) {
            $bookingsQuery->whereHas('car', function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->car . '%');
            });
        }
       
        if ($request->filled('code')) {
            $bookingsQuery->where('token', 'like', '%' . $request->code . '%');
        }

        if ($request->filled('amount')) {
            $bookingsQuery->where('amount_final', 'like', '%' . $request->amount . '%');
        }

        if ($request->filled('advance')) {
            $bookingsQuery->where('advance', 'like', '%' . $request->advance . '%');
        }

        $bookings = $bookingsQuery->paginate(15)->withQueryString();

        $completedBookings = Booking::where('status', '5')->latest()->get();
       
        return view('awaitingapproval.index', compact('bookings', 'completedBookings'));
    }

    public function approve($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 5; 
        $booking->save();

        // Log status change before updating
        Log::info("Booking {$booking->id} changed to status {$booking->status}", [
            'updated_by' => Auth::user()->username ?? 'System',
        ]);

        return redirect()->back()->with('success', 'Booking approved successfully!');
    }

    public function showByToken($token)
    {
        $booking = Booking::with(['car', 'features', 'payment']) // adjust relationships if needed
                        ->where('token', $token)
                        ->firstOrFail();

        $pickupLocation = Location::find($booking->location_pickup);
        $returnLocation = Location::find($booking->location_return);
        $payment = Payment::where('booking_id', $booking->id)->first();
        $pickupDate = Carbon::parse($booking->date_start);
        $returnDate = Carbon::parse($booking->date_stop);
        $totalRentalDays = $pickupDate->diffInDays($returnDate);
                    

        return view('reservation.view', compact('booking', 'pickupLocation', 'returnLocation', 'payment', 'pickupDate', 'returnDate', 'totalRentalDays'));
    }

    public function sendApprovalNotification(Request $request)
    {
        try {
            $booking = Booking::where('token', $request->booking_token)->firstOrFail();

            // Ensure we have the locations before sending the email
            $pickupLocation = Location::find($booking->location_pickup);
            $returnLocation = Location::find($booking->location_return);

            if ($request->notify_user) {
                Mail::to($booking->email)->send(new UserBookingConfirmation($booking,$pickupLocation,$returnLocation));
            }

            if ($request->notify_admin) {
                $emailTo = Setting::where('key', 'email_to')->value('value');
                $emailFrom = Setting::where('key', 'email_from')->value('value');

                config(['mail.from.address' => $emailFrom]);

                Mail::to($emailTo)->send(new AdminBookingApproved($booking,$pickupLocation, $returnLocation));
            }

            return response()->json(['message' => 'Notification email(s) sent successfully.']);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Email sending failed: ' . $e->getMessage()], 500);
        }
    }
        
    public function showCalendar(Request $request)
    {
        $cars = Car::where('situation', 'Active')->get();

        $bookingsQuery = Booking::with('car')->latest();

        $bookings = $bookingsQuery->get();

        $bookingsByDate = $bookings->map(function($booking) {
            $dateStart = Carbon::parse($booking->date_start);  

            return [
                'booking_id' => $booking->id,
                'date_start' => $dateStart->format('Y-m-d H:i'), 
                'car_id' => $booking->car_id,
                'token' => $booking->token,
                'car_title' => $booking->car->title,
            ];
        });

        // Return the calendar view with the bookings data
        return view('reservation.calendar', compact('bookings', 'cars', 'bookingsByDate'));
    }

}