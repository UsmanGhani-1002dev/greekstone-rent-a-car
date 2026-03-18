@extends('layouts.adminmenu')



@section('full_content')

    <x-navigation title="Reservation | Calendar" titleimage="/images/refresh.png" backLink="javascript:location.reload()"

        button1Image="/images/add.png" button1Text="Add New" button1Link="" button2Image="/images/sort_edit.png"

        button2Text="Classification" />



    <!-- Calendar Element -->

    <div id="calendar" style="width: 100%;"></div>



    <div id="booking-details" style="margin-top: 20px; padding: 10px; background-color: #f9f9f9; border-radius: 5px; display: none; margin-top: 30px;">

        <h4>Booking Details</h4>

        <p><strong>Booking ID:</strong> <a href="" id="booking-id-link" target="_blank"><span id="booking-id"></span></a></p>

        <p><strong>Car:</strong> <span id="car-title"></span></p>

        <p><strong>Booking Date:</strong> <span id="start-date"></span></p>

        <p><strong>Token:</strong> <span id="token"></span></p>

    </div>



    <!-- jQuery -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



    <!-- FullCalendar JS and CSS -->

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/moment@2.18.1/moment.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.js"></script>



    <style>

        #calendar {

            max-width: 100%;

            margin: 0 auto;

        }



        .fc-header-toolbar {

            background-color: #f4f4f4;

            padding: 10px;

            border-radius: 5px;

        }



        /* Optional: Style calendar events */

        .fc-event {

            background-color: #005ec2;

            color: white;

            border-radius: 3px;

        }



        .fc-event:hover {

            background-color: #0056b3;

        }



        #booking-details {

            margin-top: 30px;

        }



        #booking-id{

            color:#0056b3;

        }



        #booking-id:hover{

            text-decoration: underline;

        }

    </style>



    <script>

        $(document).ready(function() {

            var bookings = @json($bookingsByDate);



            function getCurrentDate() {

                return moment().format('YYYY-MM-DD');

            }



            function showTodaysBookings() {

                var today = getCurrentDate();



                var todaysBookings = bookings.filter(function(booking) {

                    return booking.date_start === today;

                });



                // If there are bookings for today, display them

                if (todaysBookings.length > 0) {

                    var booking = todaysBookings[0]; 

                    $('#booking-details').show();

                    $('#booking-id').text(booking.booking_id);

                    $('#car-title').text(booking.car_title);

                    $('#start-date').text(booking.date_start);

                    $('#token').text(booking.token);

                } else {

                    $('#booking-details').hide(); 

                }

            }



            // Initialize FullCalendar

            $('#calendar').fullCalendar({

                events: bookings.map(function(booking) {

                    return {

                        title: 'Booking ID: ' + booking.booking_id + ' | ' + booking.car_title,

                        start: booking.date_start,

                        description: 'Car Title: ' + booking.car_title,

                        booking_data: booking

                    };

                }),



                eventRender: function(event, element) {

                    element.find('.fc-time').remove();

                    element.find('.fc-title').text('Booking ID: ' + event.booking_data.booking_id + ' | ' + event.booking_data.car_title);

                },



                // Event click handler

                eventClick: function(event) {

                    // Set the link for the Booking ID

                    var editUrl = '/bookings/' + event.booking_data.booking_id + '/edit';

                    $('#booking-id-link').attr('href', editUrl); 

                    $('#booking-id').text(event.booking_data.booking_id); 



                    $('#booking-details').show();

                    $('#car-title').text(event.booking_data.car_title);

                    $('#start-date').text(event.booking_data.date_start);

                    $('#token').text(event.booking_data.token);

                },



                // Additional FullCalendar options

                header: {

                    left: 'prev,next today',

                    center: 'title',

                    right: 'month,agendaWeek,agendaDay'

                },

            });





            showTodaysBookings();

        });

    </script>

@endsection

