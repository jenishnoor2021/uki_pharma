<?php

namespace App\Http\Controllers;

use Exception;
use Validator;
use App\Models\User;
use App\Models\Career;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Enquiries;
use App\Models\Gallery;
use App\Mail\MedicalEnquiryMail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class AdminController extends Controller
{

    public function login(Request $req)
    {
        // return $req->input();
        $user = User::where(['username' => $req->username])->first();
        if (!$user || !Hash::check($req->password, $user->password)) {
            return redirect()->back()->with('alert-error', 'Username or password is not matched');
            // return "Username or password is not matched";
        } else {
            if ($user->is_active == 1) {
                Auth::loginUsingId($user->id);
                $req->session()->put('user', $user);
                return redirect('/admin/dashboard');
            } else {
                return redirect()->back()->with('alert-error', 'Your account is not activated. Please contact to administrator!!');
            }
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }

    public function dashboard()
    {
        $countGallery = Gallery::Where('is_active', 1)->count();
        $countContacts = Contact::count();
        $countCareers = Career::count();
        $countEnquires = Enquiries::count();

        return view('admin.index', compact('countGallery', 'countContacts', 'countCareers', 'countEnquires'));
    }

    public function profiledit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.profile.edit', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        $user = Session::get('user');
        if (!(Hash::check($request->get('current_password'), $user->password))) {
            // The passwords matches
            return redirect()->back()->with("error", "Your current password does not matches with the password you provided. Please try again.");
        }

        if (strcmp($request->get('current_password'), $request->get('new_password')) == 0) {
            //Current password and new password are same
            return redirect()->back()->with("error", "New Password cannot be same as your current password. Please choose a different password.");
        }

        $validatedData = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        //Change Password
        $user = Session::get('user');
        $user->password = bcrypt($request->get('new_password'));
        $user->original_password = $request->get('new_password');
        $user->save();

        return redirect()->back()->with("success", "Password changed successfully !");
    }

    public function siteHomePage()
    {
        // return view('auth.login');
        return view('front.index');
    }

    public function about()
    {
        return view('front.about');
    }

    public function gallery()
    {
        $galleries = Gallery::where('is_active', 1)->get();
        return view('front.gallery', compact('galleries'));
    }

    public function contact()
    {
        return view('front.contact');
    }

    public function storeContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'contact' => 'required',
            'message' => 'required',
        ]);

        // Honeypot check
        if (!empty($request->website)) {
            return back()->withErrors(['error' => 'Bot detected'])->withInput();
        }

        if ($validator->fails()) {
            return Redirect::back()->withInput($request->all())->withErrors($validator);
        }

        $input = $request->except(['website']);

        Contact::create($input);

        return redirect()->back()->with("success", "Contact request sent successfully!");
    }

    public function services()
    {
        return view('front.services');
    }

    public function medicalEnquiries()
    {
        return view('front.medical-enquiries');
    }


    public function portalLogin()
    {
        return view('front.portal-login');
    }


    public function qualifiedPerson()
    {
        return view('front.qualified-person');
    }


    public function rpRpi()
    {
        return view('front.rp-rpi');
    }


    public function mia()
    {
        return view('front.mia');
    }

    public function wdaGdp()
    {
        return view('front.wda-gdp');
    }


    public function gmpGdpComplianceRemediation()
    {
        return view('front.gmp-gdp-compliance-remediation');
    }


    public function regulatory()
    {
        return view('front.regulatory');
    }

    public function pharmacovigilance()
    {
        return view('front.pharmacovigilance');
    }

    public function licencing()
    {
        return view('front.licencing');
    }

    public function productDevelopmentCoDevelopment()
    {
        return view('front.product-development-co-development');
    }

    public function gmpGdpIsoAuditing()
    {
        return view('front.gmp-gdp-iso-auditing');
    }

    public function career()
    {
        return view('front.career');
    }

    public function storeCareer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fname' => 'required',
            'lname' => 'required',
            'email' => 'required',
            'contact' => 'required',
            // 'qualification' => 'required',
            'file' => 'required',
            'message' => 'required',
        ]);

        // Honeypot check
        if (!empty($request->website)) {
            return back()->withErrors(['error' => 'Bot detected'])->withInput();
        }

        if ($validator->fails()) {
            return Redirect::back()->withInput($request->all())->withErrors($validator);
        }

        $input = $request->except(['website']);

        if ($file = $request->file('file')) {

            $str = $file->getClientOriginalName();
            $str = str_replace(' ', '_', $str);

            $name = time() . $str;

            $file->move('career', $name);

            $input['file'] = "$name";
        }

        Career::create($input);

        return redirect()->back()->with("success", "Career request sent successfully!");
    }

    public function storeEnquiries(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fname' => 'required',
            'lname' => 'required',
            'email' => 'required',
            'contact' => 'required',
            'consumer' => 'required',
            'product' => 'required',
            'batch' => 'required',
            'message' => 'required',
        ]);

        // Honeypot check
        if (!empty($request->website)) {
            return back()->withErrors(['error' => 'Bot detected'])->withInput();
        }

        if ($validator->fails()) {
            return Redirect::back()->withInput($request->all())->withErrors($validator);
        }

        $input = $request->except(['website']);

        $enquiry = Enquiries::create($input);

        $recipients = [
            'pv@ukipmd.co.uk',
            'admin@ukipmd.co.uk',
            'ahilan@ukipmd.co.uk',
            'paresh@ukipmd.co.uk',
            'qa@ukipmd.co.uk',
        ];

        try {
            Mail::to($recipients)->send(new MedicalEnquiryMail($enquiry));
        } catch (Exception $e) {
            Log::error('Medical enquiry email failed to send: ' . $e->getMessage());
        }

        return redirect()->back()->with("success", "Mediacl enquiries sent successfully!");
    }

    public function ourManagement()
    {
        return view('front.our-management');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {}

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {}

    public function accountActive(Request $request) {}
}
