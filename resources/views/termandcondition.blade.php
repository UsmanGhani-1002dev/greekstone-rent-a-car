@extends('layouts.app')

@section('title', 'Terms & Condidtions')

@section('content')

 <!-- Hero Section -->
 <section class="relative bg-[#EFF4FC] text-primary-500 py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="md:text-7xl text-4xl font-extrabold font-lato">{{ $cmsSections->title ?? 'Terms & Conditions' }}</h1>
        <p class="mt-2 text-md text-gray-800 font-medium font-lato">{{ $cmsSections->subtitle ?? '' }}</p>
    </div>
</section>


 <!-- Terms and Conditions Content -->
 <div class="container mx-auto py-12 px-4 font-lato">
    <div class="max-w-5xl mx-auto bg-white p-8 rounded-lg">
        @if (!empty($cmsSections->text))
        <div class="prose prose-p:my-3 prose-h2:mt-6 prose-h2:mb-4 max-w-none !leading-[30px]">
                {!! $cmsSections->text !!}
        </div>
        @else
            <div class="space-y-6">   
                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">1. Age Requirement:</h2>
                <p>Driver must be a minimum of 21 years of age at the time of the rental for car Categories Α2, Β, and C. For all other car Categories minimum driver’s age is 25 years.</p>
                <p>Drivers with age more than 75 years old have to purchase "Senior Citizen's Insurance" (Currently costs 30 € ,for the whole period of the rental).</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">2. Drivers License:</h2>
                <p>A valid driving license held for at least one year is required.</p>
                <p>Driving licenses issued in any country-member of the European Union are acceptable.</p>
                <p>Driving licenses issued in the UK, in the USA, in Canada, in Australia, and in Gibraltar are also acceptable, as long as the Driving license documents are written in English. (Law: 4850/2021)</p>
                <p>Driving licenses issued in countries not members of the European Union or in countries not mentioned above, have to be accompanied by a valid International Driver’s Permit (IDP).</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">3. Minimum Rental Period:</h2>
                <p>a. Minimum rental period is one (1) day (24 hours). Every hour in excess is estimated at 1/5 of the daily rate. For over three (3) hours in excess, the renter is charged with an additional daily rate.</p>
                <p>b. Minimum rental period for internet bookings is three (3) days.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">5. Fuel:</h2>
                <p>The Renter is obliged to return the vehicle with the same amount of fuel as it had when collected. In the case of returning the vehicle with less fuel, the renter will be charged with the fuel difference. No refunds are issued for vehicles returned with more fuel than when collected.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">6. Traffic Fines:</h2>
                <p>Tickets and attached administrative sanctions resulting from any violation of the Greek Traffic Law during the rental period are solely the renter's responsibility.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">7. Insurance:</h2>
                <p>Greekstones rates include a full package of insurances known as Super Collision Damage Waiver (SCDW), also known as </p><br>
                <p class="text-md font-bold">FULL COMPREHENSIVE INSURANCE- No Excess.</p>
                <p>This Insurance package includes the following:</p>
                <ul class="pl-5 space-y-2">
                    <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>Standard Insurance (STI) (also known as “Third Party” insurance) that covers,</li>
                    <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>Death or damage to third parties up to 1.000.000 € !</li>
                    <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>Material damage to third parties (excludes the "Greekstones" vehicle) up to 1.000.000 €.</li>
                    <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>Full Collision damage waiver (FCDW): The renter is fully covered for any collision damages to the rented car. (No Excess).</li>
                    <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>Fire Protection Insurance (FPI) Covers the rented car for fire (No excess)</li>
                    <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>Theft Protection Insurance (TPI) Covers the rented car for theft (No excess) (This insurance covers only the car and not any personal belongings of the driver/passengers)</li>
                    <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>Personal Accident Insurance (PAI). Covers the driver for loss of life or total/partial permanent disability to the amount of 15,000 Euro</li>
                    <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>Road assistance: 24 hours a day, 7 days a week, valid only on Kefalonia island.</li>
                </ul>


                <p><strong>Note: Insurance does not cover:</strong></p>
                <ul class="pl-5 space-y-2">
                    <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i>Any damage which may have been caused, while the driver is under the influence of alcohol or the influence of drugs.</li>
                    <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i>While the car was driven by an unauthorized person.</li>
                    <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i>While the car was in movement on an unpaved road (except the 4X4 vehicles).</li>
                    <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i>While the car was engaged in car racing.</li>
                    <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i>While the car was engaged in illegal actions.</li>
                    <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i>Any damages to the interior of the car.</li>
                    <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i>Any damages caused on purpose.</li>
                    <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i>Loss or damage of the key.</li>
                </ul>


                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">8. Additional Driver Charge:</h2>
                <p>The First Additional Driver is Free of Charge. Second additional driver is charged 4 €/day.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">9. Baby Seats:</h2>
                <p>Available upon request (for children up to 3 years old), The first one is free of charge. Second or more: 3 € per day.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">10. Booster Seats:</h2>
                <p>Available upon request, Free of charge. The first one is free of charge. Second or more: 2 € per day.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">11. Taxes:</h2>
                <p>All rates include 24% V.A.T.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">12. Mileage Restrictions:</h2>
                <p>"Greekstones" offers "Free mileage" from the first day! No mileage restrictions!</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">13. Delivery / Collection:</h2>
                <p>Free at the airport, at "Greekstones" offices (within office hours 09.00 to 20.00) and in radius of 15 km around them. For deliveries/collections in longer distances (or for out of office hours) the extra cost will be shown at the price analysis of your booking.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">14. Across the Border Rentals:</h2>
                <p>An advance written authorization from "Greekstones" is required.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">15. Ferrying the Car:</h2>
                <p>An advance written authorization from "Greekstones" is required.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">16. Road Maps:</h2>
                <p>"Greekstones" provides a detailed Road map of Kefalonia, Free of charge.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">17. Payment Methods:</h2>
                <p>"Greekstones" accepts payments either in cash (€) or by credit card (Visa or Mastercard). Debit cards are only acceptable when transactions take place in our offices or after an in advance request. The estimated total cost of the car hire is payable at the beginning of the rental.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">18. Reservations/Availability:</h2>
                <p>All bookings and reservations are made by car Group and not by car model. "Greekstones" reserves the right to change car model to an equivalent model or to upgrade model in exceptional cases.</p>

                <h2 class="text-2xl font-semibold text-[#0000FF] font-lato">19. Cancellation Policy:</h2>
                <p>If for any reason you wish to cancel your reservation, there are no cancellation fees (We kindly request to let us know about any cancellation, the soonest possible and at least 24 hours before the agreed date & time of delivery of the car to you.)</p>

                <p class="text-lg text-gray-900 font-bold mt-8">Above terms and rates are subject to change without any notice.</p>
            </div>
        @endif
    </div>
</div>

@endsection