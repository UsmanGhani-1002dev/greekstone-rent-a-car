<?php

namespace App\Http\Controllers;

use App\Models\CmsInfo;
use App\Models\Contact;
use App\Models\Setting;
use App\Mail\ContactFormSubmitted;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $locale = session('locale', 'en');
        $cmsSections = CmsInfo::where('key', 'contact.text')->first();
        
        if ($cmsSections) {
            $cmsSections->title = $cmsSections["title_{$locale}"];
            $cmsSections->subtitle = $cmsSections["subtitle_{$locale}"];
            $cmsSections->text = html_entity_decode($cmsSections["text_{$locale}"]);
        }
        
        $mapSettings = collect(DB::table('cms_settings')->whereIn('key', [
            'latitude_map_center',
            'longitude_map_center',
            'initial_zoom',
            'svoronata_latitude',
            'svoronata_longitude',
            'latitude_ladder',
            'longitude_ladder'
        ])->pluck('value', 'key'));
        
        return view('contact', compact('cmsSections', 'mapSettings'));
    }

    public function store(Request $request)
    {
        // Validate form + reCAPTCHA input
        $request->validate([
            'dataContactname' => 'required|string',
            'dataContactsurname' => 'required|string',
            'dataContactphone' => 'required|string|max:20',
            'dataContactsender_email' => 'required|email',
            'dataContactmessage' => 'required',
            'g-recaptcha-response' => 'required', 
        ]);
    
        // Verify reCAPTCHA with Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);
    
        if (!($response->json()['success'] ?? false)) {
            return back()
                ->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.'])
                ->withInput();
        }
    
        // Save contact message
        $contactData = [
            'name' => $request->dataContactname,
            'surname' => $request->dataContactsurname,
            'address' => $request->dataContactaddress,
            'town' => $request->dataContacttown,
            'zip' => $request->dataContactzip,
            'country' => $request->dataContactcountry,
            'phone' => $request->dataContactphone,
            'fax' => $request->dataContactfax,
            'sender_email' => $request->dataContactsender_email,
            'message' => $request->dataContactmessage,
            'created_ip' => $request->ip(),
        ];
        
         Contact::create($contactData);

        try {
            $emailTo = Setting::where('key', 'email_to')->value('value') ?? 'info@greekstones-rentacar.com';
            Mail::to($emailTo)->send(new ContactFormSubmitted($contactData));
        } catch (\Exception $e) {
            Log::error('Contact form email failed: ' . $e->getMessage());
            // optionally notify user of email failure here, or just silently continue
        }
    
        return back()->with('success', __('messages.contact_success'));
    }

    public function contact_listing()
    {
        $contacts = Contact::paginate(20);
        return view('contact_form.index', compact('contacts'));
    }

    public function contact_details($id)   
    {
        $contacts = Contact::findOrFail($id); 
        return view('contact_form.view', compact('contacts'));
    }


    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();  
        return redirect()->route('contact_index')->with('success', 'Contact deleted successfully.');
    }

    public function deleteMultiple(Request $request)
    {
        $contacts = $request->input('contacts_ids');
   
        if (!empty($contacts)) {     
            Contact::whereIn('id', $contacts)->delete();
            return redirect()->back()->with('error', 'Selected Contact are deleted successfully.');
        }
   
        return redirect()->back()->with('error', 'No Contact are selected for deletion.');
    }
}
